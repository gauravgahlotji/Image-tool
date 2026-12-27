<?php

namespace App\Modules\DeveloperTools;

use App\Core\ToolRegistry;
use App\Modules\DeveloperTools\Tools\Base64Tool;
use App\Modules\DeveloperTools\Tools\HtmlEntityTool;
use App\Modules\DeveloperTools\Tools\JsonFormatterTool;
use App\Modules\DeveloperTools\Tools\UrlEncoderTool;
use App\Modules\DeveloperTools\Tools\UuidGeneratorTool;
use Illuminate\Contracts\Foundation\Application;

class Module
{
    public function register(Application $app): void
    {
        /** @var ToolRegistry $registry */
        $registry = $app->make(ToolRegistry::class);
        $registry->register(new JsonFormatterTool());
        $registry->register(new Base64Tool());
        $registry->register(new UrlEncoderTool());
        $registry->register(new HtmlEntityTool());
        $registry->register(new UuidGeneratorTool());
    }
}
