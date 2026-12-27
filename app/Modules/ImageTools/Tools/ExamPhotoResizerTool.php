<?php

namespace App\Modules\ImageTools\Tools;

use App\Core\ToolInterface;
use App\Models\ExamPreset;
use App\Models\TemporaryFile;
use App\Modules\ImageTools\Services\ImageProcessingService;

class ExamPhotoResizerTool implements ToolInterface
{
    public function __construct(private readonly ImageProcessingService $processor) {}

    public function slug(): string { return 'indian-exam-photo-resizer'; }
    public function name(): string { return 'Indian Exam Photo Resizer'; }
    public function category(): string { return 'image'; }
    public function module(): string { return 'ImageTools'; }
    public function description(): string { return 'Resize and optimize passport photographs for UPSC, IBPS, RRB, NEET, JEE, and State PSC forms.'; }

    public function execute(array $input): array
    {
        /** @var TemporaryFile $file */
        $file = $input['temporary_file'];
        $preset = isset($input['exam_preset_id']) ? ExamPreset::with('currentVersion.rule')->find($input['exam_preset_id']) : null;
        return $this->processor->process($file, $input, $preset);
    }
}
