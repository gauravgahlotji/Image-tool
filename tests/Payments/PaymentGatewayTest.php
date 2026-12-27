<?php

namespace Tests\Payments;

use App\Models\PaymentGateway;
use App\Models\PaymentOrder;
use App\Models\Plan;
use App\Models\User;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    use RefreshDatabase;

    public function test_server_ignores_client_amount_and_deduplicates_webhooks(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $plan = Plan::where('slug', 'student-pass-monthly')->firstOrFail();

        $gateway = PaymentGateway::where('code', 'razorpay')->firstOrFail();
        $gateway->setCredentials(['api_key' => 'rzp_test_123', 'api_secret' => 'secret_123', 'webhook_secret' => 'whsec_test']);
        $gateway->save();

        $manager = app(PaymentGatewayManager::class);
        $created = $manager->createOrder($user, $plan, 'razorpay', 'idem-key-001');
        /** @var PaymentOrder $order */
        $order = $created['order'];

        $this->assertSame($plan->price_paise, $order->amount_paise);

        $rawPayload = json_encode([
            'event' => 'payment.captured',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => 'pay_test_999',
                        'notes' => ['order_number' => $order->order_number],
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $signature = hash_hmac('sha256', $rawPayload, 'whsec_test');

        $this->postJson('/payment/webhook/razorpay', json_decode($rawPayload, true), ['X-Razorpay-Signature' => $signature])
            ->assertStatus(200)
            ->assertJson(['status' => 'processed']);

        // Replay exact same webhook: must not create duplicate payment credits
        $this->postJson('/payment/webhook/razorpay', json_decode($rawPayload, true), ['X-Razorpay-Signature' => $signature])
            ->assertStatus(200);

        $this->assertDatabaseCount('payments', 1);
    }
}
