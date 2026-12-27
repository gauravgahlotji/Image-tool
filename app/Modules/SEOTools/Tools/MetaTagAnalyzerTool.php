<?php

namespace App\Modules\SEOTools\Tools;

use App\Core\ToolInterface;

class MetaTagAnalyzerTool implements ToolInterface
{
    public function slug(): string { return 'meta-tag-analyzer'; }
    public function name(): string { return 'Meta Tag Analyzer'; }
    public function category(): string { return 'seo'; }
    public function module(): string { return 'SEOTools'; }
    public function description(): string { return 'Audit HTML <head> snippets for title length, description length, canonical, and Open Graph tags (SSRF-safe pasted HTML).'; }

    public function execute(array $input): array
    {
        $html = (string) ($input['html'] ?? '');

        preg_match('/<title>(.*?)<\/title>/is', $html, $titleMatch);
        preg_match('/<meta[^>]+name=["\']description["\'][^>]+content=["\']([^"\']*)["\']/is', $html, $descMatch);
        preg_match('/<link[^>]+rel=["\']canonical["\'][^>]+href=["\']([^"\']*)["\']/is', $html, $canonMatch);
        preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']*)["\']/is', $html, $ogMatch);

        $title = trim($titleMatch[1] ?? '');
        $desc = trim($descMatch[1] ?? '');
        $canonical = trim($canonMatch[1] ?? '');
        $ogTitle = trim($ogMatch[1] ?? '');

        $warnings = [];
        if (mb_strlen($title) < 20 || mb_strlen($title) > 65) {
            $warnings[] = 'Recommended title length is 20 to 65 characters.';
        }
        if (mb_strlen($desc) < 70 || mb_strlen($desc) > 160) {
            $warnings[] = 'Recommended meta description length is 70 to 160 characters.';
        }
        if ($canonical === '') {
            $warnings[] = 'Missing canonical link tag.';
        }

        return [
            'valid' => true,
            'title' => $title,
            'title_length' => mb_strlen($title),
            'description' => $desc,
            'description_length' => mb_strlen($desc),
            'canonical' => $canonical,
            'og_title' => $ogTitle,
            'warnings' => $warnings,
        ];
    }
}
