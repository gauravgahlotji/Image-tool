<?php

namespace App\Modules\TextTools\Tools;

use App\Core\ToolInterface;

class WordCounterTool implements ToolInterface
{
    public function slug(): string { return 'word-counter'; }
    public function name(): string { return 'Word Counter'; }
    public function category(): string { return 'text'; }
    public function module(): string { return 'TextTools'; }
    public function description(): string { return 'Count words, characters, sentences, paragraphs, and estimated reading time.'; }

    public function execute(array $input): array
    {
        $text = (string) ($input['content'] ?? '');
        $trimmed = trim($text);
        $words = $trimmed === '' ? [] : preg_split('/\s+/u', $trimmed, -1, PREG_SPLIT_NO_EMPTY);
        $wordCount = is_array($words) ? count($words) : 0;
        $chars = mb_strlen($text);
        $charsNoSpaces = mb_strlen(preg_replace('/\s+/u', '', $text) ?? '');
        $lines = $trimmed === '' ? 0 : count(preg_split('/\r\n|\r|\n/', $trimmed) ?: []);

        return [
            'valid' => true,
            'words' => $wordCount,
            'characters' => $chars,
            'characters_no_spaces' => $charsNoSpaces,
            'lines' => $lines,
            'reading_minutes' => max(1, (int) ceil($wordCount / 200)),
        ];
    }
}
