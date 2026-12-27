<?php

namespace App\Modules\DeveloperTools\Tools;

use App\Core\ToolInterface;

class JsonFormatterTool implements ToolInterface
{
    public function slug(): string { return 'json-formatter'; }
    public function name(): string { return 'JSON Formatter'; }
    public function category(): string { return 'developer'; }
    public function module(): string { return 'DeveloperTools'; }
    public function description(): string { return 'Format, validate, and minify JSON payloads cleanly.'; }

    public function execute(array $input): array
    {
        $raw = (string) ($input['content'] ?? '');
        $mode = (string) ($input['mode'] ?? 'pretty');

        try {
            $decoded = json_decode($raw, false, 512, JSON_THROW_ON_ERROR);
            $flags = $mode === 'minify' ? JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE : JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
            $formatted = json_encode($decoded, $flags | JSON_THROW_ON_ERROR);

            return [
                'valid' => true,
                'output' => $formatted,
                'byte_length' => strlen($formatted),
            ];
        } catch (\JsonException $e) {
            return [
                'valid' => false,
                'error' => 'Invalid JSON: ' . $e->getMessage(),
            ];
        }
    }
}
