<?php

namespace App\Modules\ImageTools\Tools;

use App\Core\ToolInterface;
use App\Models\TemporaryFile;
use App\Modules\ImageTools\Services\ImageProcessingService;

class ImageFormatConverterTool implements ToolInterface
{
    public function __construct(private readonly ImageProcessingService $processor) {}

    public function slug(): string { return 'image-format-converter'; }
    public function name(): string { return 'JPG/PNG/WebP Converter'; }
    public function category(): string { return 'image'; }
    public function module(): string { return 'ImageTools'; }
    public function description(): string { return 'Convert images safely between JPG, PNG, and WebP formats.'; }

    public function execute(array $input): array
    {
        /** @var TemporaryFile $file */
        $file = $input['temporary_file'];
        return $this->processor->process($file, $input);
    }
}
