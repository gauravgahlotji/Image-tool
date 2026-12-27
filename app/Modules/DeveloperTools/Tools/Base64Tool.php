<?php

namespace App\Modules\DeveloperTools\Tools;

use App\Core\ToolInterface;

class Base64Tool implements ToolInterface
{
    public function slug(): string { return 'base64-encoder-decoder'; }
    public function name(): string { return 'Base64 Encoder/Decoder'; }
    public function category(): string { return 'developer'; }
    public function module(): string { return 'DeveloperTools'; }
    public function description(): string { return 'Encode plain text to Base64 or decode Base64 strings safely.'; }

    public function execute(array $input): array
    {
        $raw = (string) ($input['content'] ?? '');
        $action = (string) ($input['action'] ?? 'encode');

        if ($action === 'decode') {
            $decoded = base64_decode($raw, true);
            if ($decoded === false) {
                return ['valid' => false, 'error' => 'Input is not valid Base64 data.'];
            }
            return ['valid' => true, 'output' => $decoded];
        }

        return ['valid' => true, 'output' => base64_encode($raw)];
    }
}
