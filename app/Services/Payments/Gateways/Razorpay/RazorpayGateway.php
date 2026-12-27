<?php

namespace App\Services\Payments\Gateways\Razorpay;

use App\Models\Payment;
use App\Models\PaymentOrder;
use App\Services\Payments\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RazorpayGateway implements PaymentGatewayInterface
{
    public function code(): string
    {
        return 'razorpay';
    }

    public function createOrder(PaymentOrder $order, array $credentials, string $mode): array
    {
        if (empty($credentials['api_key']) || empty($credentials['api_secret'])) {
            return [
                'gateway_order_id' => 'order_rzp_sandbox_' . $order->order_number,
                'sandbox_simulated' => true,
            ];
        }

        $response = Http::withBasicAuth($credentials['api_key'], $credentials['api_secret'])
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $order->amount_paise,
                'currency' => $order->currency,
                'receipt' => $order->order_number,
            ]);

        return $response->json() ?? [];
    }

    public function verifyCallbackSignature(array $payload, array $credentials): bool
    {
        $secret = (string) ($credentials['api_secret'] ?? '');
        $orderId = (string) ($payload['razorpay_order_id'] ?? '');
        $paymentId = (string) ($payload['razorpay_payment_id'] ?? '');
        $signature = (string) ($payload['razorpay_signature'] ?? '');

        if ($secret === '' || $orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $rawPayload, Request $request, array $credentials): bool
    {
        $webhookSecret = (string) ($credentials['webhook_secret'] ?? '');
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if ($webhookSecret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $webhookSecret);
        return hash_equals($expected, $signature);
    }

    public function parseWebhookPayload(string $rawPayload): array
    {
        $json = json_decode($rawPayload, true) ?: [];
        $entity = $json['payload']['payment']['entity'] ?? [];

        return [
            'event_id' => (string) ($json['event'] . '_' . ($entity['id'] ?? sha1($rawPayload))),
            'event_type' => (string) ($json['event'] ?? 'payment.captured'),
            'order_number' => $entity['notes']['order_number'] ?? ($entity['order_id'] ?? null),
            'gateway_payment_id' => $entity['id'] ?? null,
            'status' => ($json['event'] ?? '') === 'payment.captured' ? 'captured' : 'failed',
        ];
    }

    public function refund(Payment $payment, int $amountPaise, string $reason, array $credentials, string $mode): array
    {
        return [
            'gateway_refund_id' => 'rfnd_' . uniqid(),
            'status' => 'processed',
            'mode' => $mode,
            'amount_paise' => $amountPaise,
            'reason' => $reason,
        ];
    }
}
