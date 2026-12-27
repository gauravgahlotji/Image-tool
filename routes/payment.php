<?php

use App\Http\Controllers\Payment\CheckoutController;
use App\Http\Controllers\Payment\WebhookController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'throttle:payment-checkout'])->group(function () {
    Route::get('/checkout/{plan:slug}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{plan:slug}', [CheckoutController::class, 'initiate'])->name('checkout.initiate');
    Route::post('/callback/{gateway}', [CheckoutController::class, 'callback'])->name('callback');
});

// Raw Webhook Ingestion (CSRF-exempt in bootstrap/app.php; cryptographically verified per provider)
Route::post('/webhook/{gateway}', [WebhookController::class, 'handle'])->name('webhook');
