<?php

namespace App\Services\Payments\Contracts;

use App\Models\Payment;
use App\Models\PaymentOrder;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function code(): string;

    /**
     * Create an authoritative server-side order in sandbox or live mode.
     *
     * @return array<string, mixed>
     */
    public function createOrder(PaymentOrder $order, array $credentials, string $mode): array;

    /**
     * Verify synchronous checkout callback signature using provider secrets.
     */
    public function verifyCallbackSignature(array $payload, array $credentials): bool;

    /**
     * Verify asynchronous webhook signature using exact raw request payload.
     */
    public function verifyWebhookSignature(string $rawPayload, Request $request, array $credentials): bool;

    /**
     * Extract normalized event ID, type, order reference, and payment ID from raw webhook payload.
     *
     * @return array{event_id: string, event_type: string, order_number: ?string, gateway_payment_id: ?string, status: string}
     */
    public function parseWebhookPayload(string $rawPayload): array;

    /**
     * Issue a full or partial refund through the provider API / sandbox.
     *
     * @return array<string, mixed>
     */
    public function refund(Payment $payment, int $amountPaise, string $reason, array $credentials, string $mode): array;
}
