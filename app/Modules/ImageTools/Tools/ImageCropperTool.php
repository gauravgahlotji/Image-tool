<?php

namespace App\Modules\ImageTools\Tools;

use App\Core\ToolInterface;
use App\Models\TemporaryFile;
use App\Modules\ImageTools\Services\ImageProcessingService;

class ImageCropperTool implements ToolInterface
{
    public function __construct(private readonly ImageProcessingService $processor) {}

    public function slug(): string { return 'image-cropper'; }
    public function name(): string { return 'Image Cropper'; }
    public function category(): string { return 'image'; }
    public function module(): string { return 'ImageTools'; }
    public function description(): string { return 'Crop photographs, thumb impressions, and declarations to exam aspect ratios.'; }

    public function execute(array $input): array
    {
        /** @var TemporaryFile $file */
        $file = $input['temporary_file'];
        return $this->processor->process($file, $input);
    }
}
