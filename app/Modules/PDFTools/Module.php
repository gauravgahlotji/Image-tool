<?php

namespace App\Modules\PDFTools;

use App\Core\ToolRegistry;
use App\Modules\PDFTools\Services\PdfProcessingService;
use App\Modules\PDFTools\Tools\ImageToPdfTool;
use App\Modules\PDFTools\Tools\PdfCompressorTool;
use App\Modules\PDFTools\Tools\PdfMergerTool;
use App\Modules\PDFTools\Tools\PdfSplitterTool;
use App\Modules\PDFTools\Tools\PdfToImageTool;
use Illuminate\Contracts\Foundation\Application;

class Module
{
    public function register(Application $app): void
    {
        /** @var ToolRegistry $registry */
        $registry = $app->make(ToolRegistry::class);
        $processor = $app->make(PdfProcessingService::class);

        $registry->register(new PdfCompressorTool($processor));
        $registry->register(new PdfMergerTool($processor));
        $registry->register(new PdfSplitterTool($processor));
        $registry->register(new PdfToImageTool($processor));
        $registry->register(new ImageToPdfTool($processor));
    }
}
