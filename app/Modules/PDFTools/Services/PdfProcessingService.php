<?php

namespace App\Modules\PDFTools\Services;

use App\Models\TemporaryFile;
use App\Services\Files\SecureFileService;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use setasign\Fpdi\Fpdi;

class PdfProcessingService
{
    public function __construct(private readonly SecureFileService $files)
    {
    }

    public function assertSharedHostingLimits(TemporaryFile $file, int $pageCount): void
    {
        $maxMb = (int) config('tools.default_limits.pdf_max_mb', 15);
        $maxPages = (int) config('tools.default_limits.pdf_max_pages', 50);

        if ($file->file_size_bytes > $maxMb * 1024 * 1024) {
            throw new RuntimeException("PDF exceeds shared hosting limit of {$maxMb} MB.");
        }

        if ($pageCount > $maxPages) {
            throw new RuntimeException("PDF page count ({$pageCount}) exceeds shared hosting maximum of {$maxPages} pages.");
        }
    }

    /**
     * Merge, reorder, rotate, or extract pages using FPDI (pure PHP 8.3 compatible).
     *
     * @param array<int, TemporaryFile> $sourceFiles
     * @param array<string, mixed> $options
     */
    public function buildOrTransformPdf(array $sourceFiles, array $options): array
    {
        $pdf = new Fpdi();
        $pdf->SetCompression(true);
        $totalOutputPages = 0;
        $maxPages = (int) config('tools.default_limits.pdf_max_pages', 50);

        $requestedOrder = $options['page_order'] ?? null; // e.g. [3, 1, 2]
        $extractPages = $options['extract_pages'] ?? null; // e.g. [1, 2]
        $rotateAngle = (int) ($options['rotate_degrees'] ?? 0);

        foreach ($sourceFiles as $file) {
            $path = Storage::disk($file->disk)->path($file->stored_path);
            $pageCount = $pdf->setSourceFile($path);
            $this->assertSharedHostingLimits($file, $pageCount);

            $sequence = range(1, $pageCount);
            if (is_array($extractPages) && !empty($extractPages)) {
                $sequence = array_values(array_intersect($sequence, array_map('intval', $extractPages)));
            } elseif (is_array($requestedOrder) && !empty($requestedOrder) && count($sourceFiles) === 1) {
                $sequence = array_values(array_filter(array_map('intval', $requestedOrder), static fn (int $p): bool => $p >= 1 && $p <= $pageCount));
            }

            foreach ($sequence as $pageNo) {
                $totalOutputPages++;
                if ($totalOutputPages > $maxPages) {
                    throw new RuntimeException("Combined PDF exceeds maximum {$maxPages} pages allowed on shared hosting.");
                }
                $tplId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($tplId);
                $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                $pdf->AddPage($orientation, [$size['width'], $size['height']], $rotateAngle);
                $pdf->useTemplate($tplId);
            }
        }

        $binary = $pdf->Output('S');
        $purpose = (string) ($options['purpose'] ?? 'pdf_output');
        $filename = (string) ($options['output_filename'] ?? 'toolnest_document.pdf');

        $output = $this->files->createOutputRecord($binary, $filename, 'application/pdf', $purpose, $sourceFiles[0]->user_id ?? null);

        return [
            'valid' => true,
            'output_token' => $output->token,
            'download_expires_at' => $output->expires_at->toIso8601String(),
            'page_count' => $totalOutputPages,
            'file_size_kb' => round(strlen($binary) / 1024, 2),
            'format' => 'PDF',
        ];
    }

    /**
     * Convert one or more uploaded images (Photo ID, Certificates, Multi-doc) into a single clean PDF.
     *
     * @param array<int, TemporaryFile> $imageFiles
     */
    public function imagesToPdf(array $imageFiles, array $options): array
    {
        $pdf = new Fpdi();
        $pdf->SetCompression(true);
        $count = 0;

        foreach ($imageFiles as $file) {
            $path = Storage::disk($file->disk)->path($file->stored_path);
            $info = @getimagesize($path);
            if ($info === false) {
                throw new RuntimeException("Invalid image file [{$file->original_filename}].");
            }
            $count++;
            $pdf->AddPage('P', 'A4');
            // Fit image cleanly within A4 (210x297 mm) with 12mm margin
            $pdf->Image($path, 12, 12, 186, 0);
        }

        $binary = $pdf->Output('S');
        $filename = (string) ($options['output_filename'] ?? 'indian_exam_documents.pdf');
        $output = $this->files->createOutputRecord($binary, $filename, 'application/pdf', 'image_to_pdf', $imageFiles[0]->user_id ?? null);

        return [
            'valid' => true,
            'output_token' => $output->token,
            'download_expires_at' => $output->expires_at->toIso8601String(),
            'page_count' => $count,
            'file_size_kb' => round(strlen($binary) / 1024, 2),
            'format' => 'PDF',
        ];
    }

    public function pdfToImages(TemporaryFile $pdfFile, array $options): array
    {
        $path = Storage::disk($pdfFile->disk)->path($pdfFile->stored_path);
        if (!extension_loaded('imagick')) {
            return [
                'valid' => false,
                'shared_hosting_notice' => 'PDF-to-Image rasterization requires the PHP Imagick extension (supported on Hostinger PHP 8.3 plans with Imagick enabled). Please verify php-imagick is active in hPanel.',
            ];
        }

        $imagick = new \Imagick();
        $dpi = max(72, min(300, (int) ($options['dpi'] ?? 150)));
        $imagick->setResolution($dpi, $dpi);
        $imagick->readImage($path);

        $pages = $imagick->getNumberImages();
        $this->assertSharedHostingLimits($pdfFile, $pages);

        $outputs = [];
        foreach ($imagick as $index => $page) {
            $page->setImageFormat('jpeg');
            $page->setImageCompressionQuality(85);
            $blob = $page->getImageBlob();
            $rec = $this->files->createOutputRecord($blob, 'page_' . ($index + 1) . '.jpg', 'image/jpeg', 'pdf_to_image', $pdfFile->user_id);
            $outputs[] = [
                'page' => $index + 1,
                'output_token' => $rec->token,
                'file_size_kb' => round(strlen($blob) / 1024, 2),
            ];
        }
        $imagick->clear();

        return [
            'valid' => true,
            'pages_rendered' => count($outputs),
            'outputs' => $outputs,
        ];
    }
}
