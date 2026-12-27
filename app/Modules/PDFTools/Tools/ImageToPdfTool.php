<?php

namespace App\Modules\PDFTools\Tools;

use App\Core\ToolInterface;
use App\Modules\PDFTools\Services\PdfProcessingService;

class ImageToPdfTool implements ToolInterface
{
    public function __construct(private readonly PdfProcessingService $processor) {}

    public function slug(): string { return 'image-to-pdf'; }
    public function name(): string { return 'Image to PDF'; }
    public function category(): string { return 'pdf'; }
    public function module(): string { return 'PDFTools'; }
    public function description(): string { return 'Build clean Photo ID, Aadhaar, or Certificate PDFs from scanned JPG/PNG images.'; }

    public function execute(array $input): array
    {
        return $this->processor->imagesToPdf($input['temporary_files'], [
            'output_filename' => $input['output_filename'] ?? 'photo_id_certificate.pdf',
        ]);
    }
}
