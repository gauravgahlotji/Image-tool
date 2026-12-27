<?php

namespace App\Modules\PDFTools\Tools;

use App\Core\ToolInterface;
use App\Modules\PDFTools\Services\PdfProcessingService;

class PdfCompressorTool implements ToolInterface
{
    public function __construct(private readonly PdfProcessingService $processor) {}

    public function slug(): string { return 'pdf-compressor'; }
    public function name(): string { return 'PDF Compressor'; }
    public function category(): string { return 'pdf'; }
    public function module(): string { return 'PDFTools'; }
    public function description(): string { return 'Optimize PDF streams for UPSC/SSC/Scholarship portal size limits.'; }

    public function execute(array $input): array
    {
        return $this->processor->buildOrTransformPdf([$input['temporary_file']], [
            'purpose' => 'pdf_compress',
            'output_filename' => 'compressed_document.pdf',
        ]);
    }
}
