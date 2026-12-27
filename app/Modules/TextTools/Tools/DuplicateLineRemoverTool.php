<?php

namespace App\Modules\TextTools\Tools;

use App\Core\ToolInterface;

class DuplicateLineRemoverTool implements ToolInterface
{
    public function slug(): string { return 'duplicate-line-remover'; }
    public function name(): string { return 'Duplicate Line Remover'; }
    public function category(): string { return 'text'; }
    public function module(): string { return 'TextTools'; }
    public function description(): string { return 'Remove duplicate lines while preserving first-seen order.'; }

    public function execute(array $input): array
    {
        $text = (string) ($input['content'] ?? '');
        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $unique = array_values(array_unique($lines));

        return [
            'valid' => true,
            'original_count' => count($lines),
            'unique_count' => count($unique),
            'removed_count' => count($lines) - count($unique),
            'output' => implode("\n", $unique),
        ];
    }
}
