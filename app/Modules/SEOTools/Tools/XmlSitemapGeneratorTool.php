<?php

namespace App\Modules\SEOTools\Tools;

use App\Core\ToolInterface;

class XmlSitemapGeneratorTool implements ToolInterface
{
    public function slug(): string { return 'xml-sitemap-generator'; }
    public function name(): string { return 'XML Sitemap Generator'; }
    public function category(): string { return 'seo'; }
    public function module(): string { return 'SEOTools'; }
    public function description(): string { return 'Build valid XML sitemaps from URL lists with change frequency and priority.'; }

    public function execute(array $input): array
    {
        $urls = array_filter(array_map('trim', explode("\n", (string) ($input['urls'] ?? ''))));
        $freq = (string) ($input['changefreq'] ?? 'weekly');
        $priority = (string) ($input['priority'] ?? '0.8');

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $url) {
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                continue;
            }
            $escaped = htmlspecialchars($url, ENT_XML1, 'UTF-8');
            $xml .= "  <url>\n    <loc>{$escaped}</loc>\n    <changefreq>{$freq}</changefreq>\n    <priority>{$priority}</priority>\n  </url>\n";
        }
        $xml .= '</urlset>';

        return ['valid' => true, 'output' => $xml];
    }
}
