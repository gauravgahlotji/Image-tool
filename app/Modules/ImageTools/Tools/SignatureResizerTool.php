<?php

namespace App\Modules\ImageTools\Tools;

use App\Core\ToolInterface;
use App\Models\ExamPreset;
use App\Models\TemporaryFile;
use App\Modules\ImageTools\Services\ImageProcessingService;

class SignatureResizerTool implements ToolInterface
{
    public function __construct(private readonly ImageProcessingService $processor) {}

    public function slug(): string { return 'signature-resizer'; }
    public function name(): string { return 'Signature Resizer'; }
    public function category(): string { return 'image'; }
    public function module(): string { return 'ImageTools'; }
    public function description(): string { return 'Prepare crisp black/blue ink signatures in exact KB and pixel ranges required by Indian portals.'; }

    public function execute(array $input): array
    {
        /** @var TemporaryFile $file */
        $file = $input['temporary_file'];
        $preset = isset($input['exam_preset_id']) ? ExamPreset::with('currentVersion.rule')->find($input['exam_preset_id']) : null;
        $defaults = ['target_width' => $input['target_width'] ?? 140, 'target_height' => $input['target_height'] ?? 60, 'min_kb' => 10, 'max_kb' => 20, 'format' => 'jpg'];
        return $this->processor->process($file, array_merge($defaults, $input), $preset);
    }
}
