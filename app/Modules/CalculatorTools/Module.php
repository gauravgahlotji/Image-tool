<?php

namespace App\Modules\CalculatorTools;

use App\Core\ToolRegistry;
use App\Modules\CalculatorTools\Tools\AgeCalculatorTool;
use App\Modules\CalculatorTools\Tools\PercentageCalculatorTool;
use Illuminate\Contracts\Foundation\Application;

class Module
{
    public function register(Application $app): void
    {
        /** @var ToolRegistry $registry */
        $registry = $app->make(ToolRegistry::class);
        $registry->register(new AgeCalculatorTool());
        $registry->register(new PercentageCalculatorTool());
    }
}
