<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique(); // cashfree | razorpay | payu
            $table->string('display_name', 80);
            $table->boolean('is_enabled')->default(false)->index();
            $table->string('mode', 20)->default('sandbox'); // sandbox | live
            $table->unsignedInteger('display_priority')->default(10);
            $table->json('supported_methods')->nullable(); // ["upi","cards","netbanking"]
            $table->text('encrypted_credentials')->nullable(); // Laravel Crypt encrypted JSON
            $table->string('webhook_url', 255)->nullable();
            $table->timestamp('last_tested_at')->nullable();
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('billing_interval', 30)->default('monthly'); // one_time | monthly | yearly
            $table->unsignedInteger('price_paise'); // Authoritative server-side amount in paise (INR * 100)
            $table->string('currency', 3)->default('INR');
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('plans')->restrictOnDelete();
            $table->string('status', 30)->default('active')->index(); // active | expired | cancelled
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable()->index();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 64)->unique();
            $table->string('idempotency_key', 100)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->string('gateway_code', 40)->index();
            $table->string('gateway_mode', 20)->default('sandbox');
            $table->string('gateway_order_id', 120)->nullable()->index();
            $table->unsignedInteger('amount_paise'); // Server-calculated only
            $table->string('currency', 3)->default('INR');
            $table->string('status', 30)->default('created')->index(); // created | pending | paid | failed | refunded
            $table->json('gateway_metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_order_id')->constrained('payment_orders')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('gateway_code', 40)->index();
            $table->string('gateway_payment_id', 140)->unique();
            $table->unsignedInteger('amount_paise');
            $table->string('currency', 3)->default('INR');
            $table->string('payment_method', 50)->nullable();
            $table->string('status', 30)->index(); // captured | failed | refunded | partially_refunded
            $table->boolean('signature_verified')->default(false);
            $table->json('raw_verification_payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('gateway_code', 40)->index();
            $table->string('event_id', 160);
            $table->string('event_type', 100);
            $table->boolean('signature_valid')->default(false);
            $table->longText('raw_payload');
            $table->json('headers_snapshot')->nullable();
            $table->string('processing_status', 30)->default('received'); // received | processed | duplicate_ignored | rejected
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['gateway_code', 'event_id'], 'uniq_gateway_webhook_event');
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
            $table->foreignId('initiated_by')->constrained('users')->restrictOnDelete();
            $table->string('gateway_refund_id', 140)->nullable()->unique();
            $table->unsignedInteger('amount_paise');
            $table->string('reason', 255);
            $table->string('status', 30)->default('pending'); // pending | processed | failed
            $table->json('gateway_response')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('payment_webhook_events');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_orders');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('payment_gateways');
    }
};
