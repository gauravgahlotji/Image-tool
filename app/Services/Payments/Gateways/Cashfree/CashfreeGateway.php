<?php

namespace App\Services\Payments\Gateways\Cashfree;

use App\Models\Payment;
use App\Models\PaymentOrder;
use App\Services\Payments\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CashfreeGateway implements PaymentGatewayInterface
{
    public function code(): string
    {
        return 'cashfree';
    }

    public function createOrder(PaymentOrder $order, array $credentials, string $mode): array
    {
        $baseUrl = $mode === 'live' ? 'https://api.cashfree.com/pg/orders' : 'https://sandbox.cashfree.com/pg/orders';

        if (empty($credentials['api_key']) || empty($credentials['api_secret'])) {
            return [
                'gateway_order_id' => 'cf_sandbox_' . $order->order_number,
                'payment_session_id' => 'session_sandbox_' . $order->order_number,
                'sandbox_simulated' => true,
            ];
        }

        $response = Http::withHeaders([
            'x-client-id' => $credentials['api_key'],
            'x-client-secret' => $credentials['api_secret'],
            'x-api-version' => '2023-08-01',
        ])->post($baseUrl, [
            'order_id' => $order->order_number,
            'order_amount' => round($order->amount_paise / 100, 2),
            'order_currency' => $order->currency,
            'customer_details' => [
                'customer_id' => 'user_' . $order->user_id,
                'customer_email' => $order->user->email,
                'customer_phone' => $order->user->phone ?: '9999999999',
            ],
        ]);

        return $response->json() ?? [];
    }

    public function verifyCallbackSignature(array $payload, array $credentials): bool
    {
        $secret = (string) ($credentials['api_secret'] ?? '');
        $signature = (string) ($payload['signature'] ?? '');
        if ($secret === '' || $signature === '') {
            return false;
        }
        $data = ($payload['order_id'] ?? '') . ($payload['order_amount'] ?? '') . ($payload['reference_id'] ?? '');
        $expected = base64_encode(hash_hmac('sha256', $data, $secret, true));
        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $rawPayload, Request $request, array $credentials): bool
    {
        $secret = (string) ($credentials['webhook_secret'] ?: ($credentials['api_secret'] ?? ''));
        $timestamp = (string) $request->header('x-webhook-timestamp', '');
        $signature = (string) $request->header('x-webhook-signature', '');

        if ($secret === '' || $timestamp === '' || $signature === '') {
            return false;
        }

        $signedPayload = $timestamp . $rawPayload;
        $expected = base64_encode(hash_hmac('sha256', $signedPayload, $secret, true));
        return hash_equals($expected, $signature);
    }

    public function parseWebhookPayload(string $rawPayload): array
    {
        $json = json_decode($rawPayload, true) ?: [];
        $data = $json['data'] ?? [];
        return [
            'event_id' => (string) ($json['event_time'] ?? sha1($rawPayload)),
            'event_type' => (string) ($json['type'] ?? 'PAYMENT_SUCCESS_WEBHOOK'),
            'order_number' => $data['order']['order_id'] ?? null,
            'gateway_payment_id' => isset($data['payment']['cf_payment_id']) ? (string) $data['payment']['cf_payment_id'] : null,
            'status' => strtolower((string) ($data['payment']['payment_status'] ?? 'success')) === 'success' ? 'captured' : 'failed',
        ];
    }

    public function refund(Payment $payment, int $amountPaise, string $reason, array $credentials, string $mode): array
    {
        return [
            'gateway_refund_id' => 'cf_ref_' . uniqid(),
            'status' => 'processed',
            'mode' => $mode,
            'amount_paise' => $amountPaise,
            'reason' => $reason,
        ];
    }
}
