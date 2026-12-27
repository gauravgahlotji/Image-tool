<?php

namespace App\Modules\PDFTools\Tools;

use App\Core\ToolInterface;
use App\Modules\PDFTools\Services\PdfProcessingService;

class PdfSplitterTool implements ToolInterface
{
    public function __construct(private readonly PdfProcessingService $processor) {}

    public function slug(): string { return 'pdf-splitter'; }
    public function name(): string { return 'PDF Splitter'; }
    public function category(): string { return 'pdf'; }
    public function module(): string { return 'PDFTools'; }
    public function description(): string { return 'Extract, reorder, or rotate specific pages from multi-page PDF documents.'; }

    public function execute(array $input): array
    {
        return $this->processor->buildOrTransformPdf([$input['temporary_file']], [
            'purpose' => 'pdf_split',
            'extract_pages' => $input['extract_pages'] ?? null,
            'page_order' => $input['page_order'] ?? null,
            'rotate_degrees' => $input['rotate_degrees'] ?? 0,
            'output_filename' => 'extracted_pages.pdf',
        ]);
    }
}
