<?php

namespace App\Core;

use App\Services\Payments\Contracts\PaymentGatewayInterface;
use App\Services\Payments\Gateways\Cashfree\CashfreeGateway;
use App\Services\Payments\Gateways\PayU\PayUGateway;
use App\Services\Payments\Gateways\Razorpay\RazorpayGateway;
use Illuminate\Contracts\Foundation\Application;

class ServiceRegistrar
{
    public static function registerCoreBindings(Application $app): void
    {
        $app->singleton(ToolRegistry::class);
        $app->singleton(ToolResolver::class);
        $app->singleton(ToolManager::class);
        $app->singleton(ModuleManager::class);

        $app->bind('payment.gateway.cashfree', CashfreeGateway::class);
        $app->bind('payment.gateway.razorpay', RazorpayGateway::class);
        $app->bind('payment.gateway.payu', PayUGateway::class);

        $app->bind(PaymentGatewayInterface::class, function (Application $app) {
            return $app->make(CashfreeGateway::class);
        });
    }
}
