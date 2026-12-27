<?php

namespace App\Modules\TextTools;

use App\Core\ToolRegistry;
use App\Modules\TextTools\Tools\CaseConverterTool;
use App\Modules\TextTools\Tools\DuplicateLineRemoverTool;
use App\Modules\TextTools\Tools\WordCounterTool;
use Illuminate\Contracts\Foundation\Application;

class Module
{
    public function register(Application $app): void
    {
        /** @var ToolRegistry $registry */
        $registry = $app->make(ToolRegistry::class);
        $registry->register(new WordCounterTool());
        $registry->register(new CaseConverterTool());
        $registry->register(new DuplicateLineRemoverTool());
    }
}
