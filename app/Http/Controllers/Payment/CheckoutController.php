<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentOrder;
use App\Models\Plan;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly PaymentGatewayManager $payments)
    {
    }

    public function show(Plan $plan): View
    {
        $gateways = PaymentGateway::where('is_enabled', true)->orderBy('display_priority')->get();
        return view('payment.checkout', [
            'plan' => $plan,
            'gateways' => $gateways,
            'idempotencyKey' => Str::uuid()->toString(),
        ]);
    }

    public function initiate(Plan $plan, Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'gateway_code' => ['required', 'in:cashfree,razorpay,payu'],
            'idempotency_key' => ['required', 'string', 'max:100'],
        ]);

        $result = $this->payments->createOrder($request->user(), $plan, $data['gateway_code'], $data['idempotency_key']);

        return view('payment.checkout', [
            'plan' => $plan,
            'gateways' => PaymentGateway::where('is_enabled', true)->orderBy('display_priority')->get(),
            'activeOrder' => $result['order'],
            'gatewayPayload' => $result['gateway_payload'],
            'idempotencyKey' => $data['idempotency_key'],
        ]);
    }

    public function callback(string $gateway, Request $request): RedirectResponse
    {
        $orderNumber = (string) ($request->input('order_id') ?? $request->input('txnid') ?? $request->input('order_number'));
        $order = PaymentOrder::where('order_number', $orderNumber)->where('user_id', $request->user()->id)->firstOrFail();

        $gatewayModel = PaymentGateway::where('code', $gateway)->firstOrFail();
        $adapter = $this->payments->resolveAdapter($gateway);

        // Allow simulated sandbox completion ONLY when gateway is in sandbox mode with no live credentials
        $isSandboxSimulated = $gatewayModel->mode === 'sandbox' && empty($gatewayModel->getDecryptedCredentials()['api_secret']);
        $verified = $isSandboxSimulated || $adapter->verifyCallbackSignature($request->all(), $gatewayModel->getDecryptedCredentials());

        if (!$verified) {
            $order->update(['status' => 'failed']);
            return redirect()->route('account.dashboard')->with('status', 'Payment signature verification failed.');
        }

        $paymentId = (string) ($request->input('razorpay_payment_id') ?? $request->input('mihpayid') ?? ('sandbox_' . Str::random(10)));
        $this->payments->recordSuccessfulPayment($order, $paymentId, $request->all(), $verified);

        return redirect()->route('account.dashboard')->with('status', "Payment confirmed for order {$order->order_number}.");
    }
}
