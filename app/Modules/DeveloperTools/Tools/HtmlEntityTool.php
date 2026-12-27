<?php

namespace App\Modules\DeveloperTools\Tools;

use App\Core\ToolInterface;

class HtmlEntityTool implements ToolInterface
{
    public function slug(): string { return 'html-entity-converter'; }
    public function name(): string { return 'HTML Entity Converter'; }
    public function category(): string { return 'developer'; }
    public function module(): string { return 'DeveloperTools'; }
    public function description(): string { return 'Convert characters to HTML entities or decode HTML entities back to text.'; }

    public function execute(array $input): array
    {
        $raw = (string) ($input['content'] ?? '');
        $action = (string) ($input['action'] ?? 'encode');

        $output = $action === 'decode'
            ? html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8')
            : htmlentities($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return ['valid' => true, 'output' => $output];
    }
}
