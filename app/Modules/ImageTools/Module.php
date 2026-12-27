<?php

namespace App\Modules\ImageTools;

use App\Core\ToolRegistry;
use App\Modules\ImageTools\Services\ImageProcessingService;
use App\Modules\ImageTools\Tools\ExamPhotoResizerTool;
use App\Modules\ImageTools\Tools\ImageCompressorTool;
use App\Modules\ImageTools\Tools\ImageCropperTool;
use App\Modules\ImageTools\Tools\ImageFormatConverterTool;
use App\Modules\ImageTools\Tools\SignatureResizerTool;
use Illuminate\Contracts\Foundation\Application;

class Module
{
    public function register(Application $app): void
    {
        /** @var ToolRegistry $registry */
        $registry = $app->make(ToolRegistry::class);
        $processor = $app->make(ImageProcessingService::class);

        $registry->register(new ExamPhotoResizerTool($processor));
        $registry->register(new SignatureResizerTool($processor));
        $registry->register(new ImageCompressorTool($processor));
        $registry->register(new ImageCropperTool($processor));
        $registry->register(new ImageFormatConverterTool($processor));
    }
}
