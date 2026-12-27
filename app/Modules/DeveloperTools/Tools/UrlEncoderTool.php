<?php

namespace App\Modules\DeveloperTools\Tools;

use App\Core\ToolInterface;

class UrlEncoderTool implements ToolInterface
{
    public function slug(): string { return 'url-encoder-decoder'; }
    public function name(): string { return 'URL Encoder/Decoder'; }
    public function category(): string { return 'developer'; }
    public function module(): string { return 'DeveloperTools'; }
    public function description(): string { return 'Percent-encode or decode URLs and query parameters.'; }

    public function execute(array $input): array
    {
        $raw = (string) ($input['content'] ?? '');
        $action = (string) ($input['action'] ?? 'encode');

        return [
            'valid' => true,
            'output' => $action === 'decode' ? rawurldecode($raw) : rawurlencode($raw),
        ];
    }
}
