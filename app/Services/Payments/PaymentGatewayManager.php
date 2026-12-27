<?php

namespace App\Services\Payments;

use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentOrder;
use App\Models\PaymentWebhookEvent;
use App\Models\Plan;
use App\Models\Refund;
use App\Models\Subscription;
use App\Models\User;
use App\Services\Payments\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class PaymentGatewayManager
{
    public function resolveAdapter(string $gatewayCode): PaymentGatewayInterface
    {
        return match ($gatewayCode) {
            'cashfree' => app('payment.gateway.cashfree'),
            'razorpay' => app('payment.gateway.razorpay'),
            'payu' => app('payment.gateway.payu'),
            default => throw new InvalidArgumentException("Unsupported payment gateway [{$gatewayCode}]."),
        };
    }

    public function createOrder(User $user, Plan $plan, string $gatewayCode, string $idempotencyKey): array
    {
        $existing = PaymentOrder::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return ['order' => $existing, 'gateway_payload' => $existing->gateway_metadata ?? []];
        }

        $gatewayModel = PaymentGateway::where('code', $gatewayCode)->where('is_enabled', true)->first();
        if (!$gatewayModel) {
            throw new RuntimeException("Payment gateway [{$gatewayCode}] is disabled.");
        }

        // Never trust client-supplied amounts: always compute price from authoritative Plan record.
        $order = PaymentOrder::create([
            'order_number' => 'TNORD-' . strtoupper(Str::random(10)),
            'idempotency_key' => $idempotencyKey,
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'gateway_code' => $gatewayCode,
            'gateway_mode' => $gatewayModel->mode,
            'amount_paise' => $plan->price_paise,
            'currency' => $plan->currency,
            'status' => 'created',
        ]);

        $adapter = $this->resolveAdapter($gatewayCode);
        $gatewayPayload = $adapter->createOrder($order, $gatewayModel->getDecryptedCredentials(), $gatewayModel->mode);

        $order->update([
            'gateway_order_id' => $gatewayPayload['gateway_order_id'] ?? $order->order_number,
            'gateway_metadata' => $gatewayPayload,
            'status' => 'pending',
        ]);

        return ['order' => $order->fresh(), 'gateway_payload' => $gatewayPayload];
    }

    public function handleWebhook(string $gatewayCode, string $rawPayload, Request $request): PaymentWebhookEvent
    {
        $gatewayModel = PaymentGateway::where('code', $gatewayCode)->firstOrFail();
        $adapter = $this->resolveAdapter($gatewayCode);
        $signatureValid = $adapter->verifyWebhookSignature($rawPayload, $request, $gatewayModel->getDecryptedCredentials());
        $parsed = $adapter->parseWebhookPayload($rawPayload);

        return DB::transaction(function () use ($gatewayCode, $rawPayload, $request, $signatureValid, $parsed) {
            $duplicate = PaymentWebhookEvent::where('gateway_code', $gatewayCode)
                ->where('event_id', $parsed['event_id'])
                ->first();

            if ($duplicate) {
                return $duplicate;
            }

            $event = PaymentWebhookEvent::create([
                'gateway_code' => $gatewayCode,
                'event_id' => $parsed['event_id'],
                'event_type' => $parsed['event_type'],
                'signature_valid' => $signatureValid,
                'raw_payload' => $rawPayload,
                'headers_snapshot' => $request->headers->all(),
                'processing_status' => $signatureValid ? 'processed' : 'rejected',
                'processed_at' => now(),
            ]);

            if (!$signatureValid || empty($parsed['order_number']) || empty($parsed['gateway_payment_id'])) {
                return $event;
            }

            $order = PaymentOrder::where('order_number', $parsed['order_number'])->lockForUpdate()->first();
            if (!$order || $order->status === 'paid') {
                return $event;
            }

            $this->recordSuccessfulPayment($order, $parsed['gateway_payment_id'], $parsed, true);

            return $event;
        });
    }

    public function recordSuccessfulPayment(PaymentOrder $order, string $gatewayPaymentId, array $rawPayload, bool $signatureVerified): Payment
    {
        return DB::transaction(function () use ($order, $gatewayPaymentId, $rawPayload, $signatureVerified) {
            $existing = Payment::where('gateway_payment_id', $gatewayPaymentId)->first();
            if ($existing) {
                return $existing;
            }

            $payment = Payment::create([
                'payment_order_id' => $order->id,
                'user_id' => $order->user_id,
                'gateway_code' => $order->gateway_code,
                'gateway_payment_id' => $gatewayPaymentId,
                'amount_paise' => $order->amount_paise,
                'currency' => $order->currency,
                'status' => 'captured',
                'signature_verified' => $signatureVerified,
                'raw_verification_payload' => $rawPayload,
                'paid_at' => now(),
            ]);

            $order->update(['status' => 'paid']);

            if ($order->plan) {
                Subscription::create([
                    'user_id' => $order->user_id,
                    'plan_id' => $order->plan_id,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => $order->plan->billing_interval === 'yearly' ? now()->addYear() : now()->addMonth(),
                ]);
            }

            ActivityLog::create([
                'user_id' => $order->user_id,
                'event_type' => 'payment_captured',
                'subject_type' => Payment::class,
                'subject_id' => $payment->id,
                'description' => "Captured INR payment for order {$order->order_number} via {$order->gateway_code}.",
                'created_at' => now(),
            ]);

            return $payment;
        });
    }

    public function refund(Payment $payment, int $amountPaise, string $reason, User $actor): Refund
    {
        $gatewayModel = PaymentGateway::where('code', $payment->gateway_code)->firstOrFail();
        $adapter = $this->resolveAdapter($payment->gateway_code);
        $response = $adapter->refund($payment, $amountPaise, $reason, $gatewayModel->getDecryptedCredentials(), $gatewayModel->mode);

        return DB::transaction(function () use ($payment, $amountPaise, $reason, $actor, $response) {
            $refund = Refund::create([
                'payment_id' => $payment->id,
                'initiated_by' => $actor->id,
                'gateway_refund_id' => $response['gateway_refund_id'] ?? null,
                'amount_paise' => $amountPaise,
                'reason' => $reason,
                'status' => $response['status'] ?? 'processed',
                'gateway_response' => $response,
                'refunded_at' => now(),
            ]);

            $payment->update([
                'status' => $amountPaise >= $payment->amount_paise ? 'refunded' : 'partially_refunded',
            ]);

            return $refund;
        });
    }
}
