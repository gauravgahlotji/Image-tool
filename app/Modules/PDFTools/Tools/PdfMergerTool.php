<?php

namespace App\Modules\PDFTools\Tools;

use App\Core\ToolInterface;
use App\Modules\PDFTools\Services\PdfProcessingService;

class PdfMergerTool implements ToolInterface
{
    public function __construct(private readonly PdfProcessingService $processor) {}

    public function slug(): string { return 'pdf-merger'; }
    public function name(): string { return 'PDF Merger'; }
    public function category(): string { return 'pdf'; }
    public function module(): string { return 'PDFTools'; }
    public function description(): string { return 'Combine mark sheets, category certificates, and IDs into one multi-document PDF.'; }

    public function execute(array $input): array
    {
        return $this->processor->buildOrTransformPdf($input['temporary_files'], [
            'purpose' => 'pdf_merge',
            'output_filename' => 'merged_certificates.pdf',
            'rotate_degrees' => $input['rotate_degrees'] ?? 0,
        ]);
    }
}
