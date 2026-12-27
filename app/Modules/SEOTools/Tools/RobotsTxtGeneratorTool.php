<?php

namespace App\Modules\SEOTools\Tools;

use App\Core\ToolInterface;

class RobotsTxtGeneratorTool implements ToolInterface
{
    public function slug(): string { return 'robots-txt-generator'; }
    public function name(): string { return 'Robots.txt Generator'; }
    public function category(): string { return 'seo'; }
    public function module(): string { return 'SEOTools'; }
    public function description(): string { return 'Generate crawler directives and sitemap references for robots.txt.'; }

    public function execute(array $input): array
    {
        $userAgent = trim((string) ($input['user_agent'] ?? '*')) ?: '*';
        $disallow = array_filter(array_map('trim', explode("\n", (string) ($input['disallow_paths'] ?? "/admin\n/account"))));
        $allow = array_filter(array_map('trim', explode("\n", (string) ($input['allow_paths'] ?? '/'))));
        $sitemap = trim((string) ($input['sitemap_url'] ?? ''));

        $lines = ["User-agent: {$userAgent}"];
        foreach ($allow as $path) {
            $lines[] = "Allow: {$path}";
        }
        foreach ($disallow as $path) {
            $lines[] = "Disallow: {$path}";
        }
        if ($sitemap !== '') {
            $lines[] = "Sitemap: {$sitemap}";
        }

        return ['valid' => true, 'output' => implode("\n", $lines)];
    }
}
