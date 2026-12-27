<?php

namespace App\Modules\SEOTools\Tools;

use App\Core\ToolInterface;

class MetaTagGeneratorTool implements ToolInterface
{
    public function slug(): string { return 'meta-tag-generator'; }
    public function name(): string { return 'Meta Tag Generator'; }
    public function category(): string { return 'seo'; }
    public function module(): string { return 'SEOTools'; }
    public function description(): string { return 'Generate clean HTML meta, Open Graph, and canonical tags.'; }

    public function execute(array $input): array
    {
        $title = htmlspecialchars((string) ($input['title'] ?? ''), ENT_QUOTES, 'UTF-8');
        $desc = htmlspecialchars((string) ($input['description'] ?? ''), ENT_QUOTES, 'UTF-8');
        $canonical = htmlspecialchars((string) ($input['canonical_url'] ?? ''), ENT_QUOTES, 'UTF-8');
        $robots = htmlspecialchars((string) ($input['robots'] ?? 'index, follow'), ENT_QUOTES, 'UTF-8');

        $lines = [
            "<title>{$title}</title>",
            "<meta name=\"description\" content=\"{$desc}\">",
            "<meta name=\"robots\" content=\"{$robots}\">",
        ];
        if ($canonical !== '') {
            $lines[] = "<link rel=\"canonical\" href=\"{$canonical}\">";
            $lines[] = "<meta property=\"og:url\" content=\"{$canonical}\">";
        }
        $lines[] = "<meta property=\"og:title\" content=\"{$title}\">";
        $lines[] = "<meta property=\"og:description\" content=\"{$desc}\">";
        $lines[] = '<meta property="og:type" content="website">';

        return [
            'valid' => true,
            'output' => implode("\n", $lines),
        ];
    }
}
