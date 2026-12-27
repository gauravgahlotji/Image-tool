<?php

namespace App\Modules\TextTools\Tools;

use App\Core\ToolInterface;

class CaseConverterTool implements ToolInterface
{
    public function slug(): string { return 'case-converter'; }
    public function name(): string { return 'Case Converter'; }
    public function category(): string { return 'text'; }
    public function module(): string { return 'TextTools'; }
    public function description(): string { return 'Convert text between UPPERCASE, lowercase, Title Case, and Sentence case.'; }

    public function execute(array $input): array
    {
        $text = (string) ($input['content'] ?? '');
        $mode = (string) ($input['mode'] ?? 'title');

        $output = match ($mode) {
            'upper' => mb_strtoupper($text, 'UTF-8'),
            'lower' => mb_strtolower($text, 'UTF-8'),
            'title' => mb_convert_case($text, MB_CASE_TITLE, 'UTF-8'),
            default => ucfirst(mb_strtolower($text, 'UTF-8')),
        };

        return ['valid' => true, 'output' => $output];
    }
}
