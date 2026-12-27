<?php

namespace App\Modules\ImageTools\Tools;

use App\Core\ToolInterface;
use App\Models\TemporaryFile;
use App\Modules\ImageTools\Services\ImageProcessingService;

class ImageCompressorTool implements ToolInterface
{
    public function __construct(private readonly ImageProcessingService $processor) {}

    public function slug(): string { return 'image-compressor'; }
    public function name(): string { return 'Image Compressor'; }
    public function category(): string { return 'image'; }
    public function module(): string { return 'ImageTools'; }
    public function description(): string { return 'Compress JPG, PNG, and WebP files to an exact KB target with quality-loss detection.'; }

    public function execute(array $input): array
    {
        /** @var TemporaryFile $file */
        $file = $input['temporary_file'];
        return $this->processor->process($file, $input);
    }
}
