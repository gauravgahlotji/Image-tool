<?php

namespace App\Modules\SEOTools;

use App\Core\ToolRegistry;
use App\Modules\SEOTools\Tools\MetaTagAnalyzerTool;
use App\Modules\SEOTools\Tools\MetaTagGeneratorTool;
use App\Modules\SEOTools\Tools\RobotsTxtGeneratorTool;
use App\Modules\SEOTools\Tools\SchemaGeneratorTool;
use App\Modules\SEOTools\Tools\XmlSitemapGeneratorTool;
use Illuminate\Contracts\Foundation\Application;

class Module
{
    public function register(Application $app): void
    {
        /** @var ToolRegistry $registry */
        $registry = $app->make(ToolRegistry::class);
        $registry->register(new MetaTagGeneratorTool());
        $registry->register(new MetaTagAnalyzerTool());
        $registry->register(new RobotsTxtGeneratorTool());
        $registry->register(new XmlSitemapGeneratorTool());
        $registry->register(new SchemaGeneratorTool());
    }
}
