<?php

namespace App\Providers;

use App\Core\ModuleManager;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(ModuleManager $moduleManager): void
    {
        $moduleManager->bootConfiguredModules();
    }
}
