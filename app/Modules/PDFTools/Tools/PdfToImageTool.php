<?php

namespace App\Modules\PDFTools\Tools;

use App\Core\ToolInterface;
use App\Modules\PDFTools\Services\PdfProcessingService;

class PdfToImageTool implements ToolInterface
{
    public function __construct(private readonly PdfProcessingService $processor) {}

    public function slug(): string { return 'pdf-to-image'; }
    public function name(): string { return 'PDF to Image'; }
    public function category(): string { return 'pdf'; }
    public function module(): string { return 'PDFTools'; }
    public function description(): string { return 'Convert PDF pages to high-clarity JPG images.'; }

    public function execute(array $input): array
    {
        return $this->processor->pdfToImages($input['temporary_file'], $input);
    }
}
