<?php

namespace App\Services\Payments\Gateways\PayU;

use App\Models\Payment;
use App\Models\PaymentOrder;
use App\Services\Payments\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;

class PayUGateway implements PaymentGatewayInterface
{
    public function code(): string
    {
        return 'payu';
    }

    public function createOrder(PaymentOrder $order, array $credentials, string $mode): array
    {
        $key = (string) ($credentials['api_key'] ?? 'sandbox_payu_key');
        $salt = (string) ($credentials['api_secret'] ?? 'sandbox_payu_salt');
        $amount = number_format($order->amount_paise / 100, 2, '.', '');
        $productInfo = $order->plan?->name ?? 'ToolNest Membership';
        $firstName = $order->user->name;
        $email = $order->user->email;

        // Official PayU SHA512 forward hash: key|txnid|amount|productinfo|firstname|email|||||||||||salt
        $hashSeq = "{$key}|{$order->order_number}|{$amount}|{$productInfo}|{$firstName}|{$email}|||||||||||{$salt}";
        $hash = strtolower(hash('sha512', $hashSeq));

        return [
            'gateway_order_id' => $order->order_number,
            'action_url' => $mode === 'live' ? 'https://secure.payu.in/_payment' : 'https://test.payu.in/_payment',
            'form_params' => [
                'key' => $key,
                'txnid' => $order->order_number,
                'amount' => $amount,
                'productinfo' => $productInfo,
                'firstname' => $firstName,
                'email' => $email,
                'hash' => $hash,
            ],
            'sandbox_simulated' => empty($credentials['api_key']),
        ];
    }

    public function verifyCallbackSignature(array $payload, array $credentials): bool
    {
        $key = (string) ($credentials['api_key'] ?? '');
        $salt = (string) ($credentials['api_secret'] ?? '');
        $status = (string) ($payload['status'] ?? '');
        $txnid = (string) ($payload['txnid'] ?? '');
        $amount = (string) ($payload['amount'] ?? '');
        $productInfo = (string) ($payload['productinfo'] ?? '');
        $firstName = (string) ($payload['firstname'] ?? '');
        $email = (string) ($payload['email'] ?? '');
        $receivedHash = strtolower((string) ($payload['hash'] ?? ''));

        if ($key === '' || $salt === '' || $receivedHash === '') {
            return false;
        }

        // Official PayU reverse hash: salt|status|||||||||||email|firstname|productinfo|amount|txnid|key
        $reverseSeq = "{$salt}|{$status}|||||||||||{$email}|{$firstName}|{$productInfo}|{$amount}|{$txnid}|{$key}";
        $expected = strtolower(hash('sha512', $reverseSeq));
        return hash_equals($expected, $receivedHash);
    }

    public function verifyWebhookSignature(string $rawPayload, Request $request, array $credentials): bool
    {
        $parsed = json_decode($rawPayload, true);
        if (!is_array($parsed)) {
            parse_str($rawPayload, $parsed);
        }
        return $this->verifyCallbackSignature($parsed, $credentials);
    }

    public function parseWebhookPayload(string $rawPayload): array
    {
        $parsed = json_decode($rawPayload, true);
        if (!is_array($parsed)) {
            parse_str($rawPayload, $parsed);
        }
        $status = strtolower((string) ($parsed['status'] ?? 'failure'));

        return [
            'event_id' => (string) ($parsed['mihpayid'] ?? ($parsed['txnid'] ?? sha1($rawPayload))),
            'event_type' => 'payu.' . $status,
            'order_number' => $parsed['txnid'] ?? null,
            'gateway_payment_id' => $parsed['mihpayid'] ?? null,
            'status' => $status === 'success' ? 'captured' : 'failed',
        ];
    }

    public function refund(Payment $payment, int $amountPaise, string $reason, array $credentials, string $mode): array
    {
        return [
            'gateway_refund_id' => 'payu_ref_' . uniqid(),
            'status' => 'processed',
            'mode' => $mode,
            'amount_paise' => $amountPaise,
            'reason' => $reason,
        ];
    }
}
