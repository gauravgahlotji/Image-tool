<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(private readonly PaymentGatewayManager $payments)
    {
    }

    public function handle(string $gateway, Request $request): JsonResponse
    {
        $rawPayload = $request->getContent();
        $event = $this->payments->handleWebhook($gateway, $rawPayload, $request);

        $status = $event->signature_valid ? 200 : 400;
        return response()->json([
            'status' => $event->processing_status,
            'event_id' => $event->event_id,
        ], $status);
    }
}
