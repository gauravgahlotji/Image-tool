<?php

namespace App\Services\SEO;

use App\Models\ContentArticle;
use App\Models\Exam;
use App\Models\Tool;

class SeoMetaService
{
    public function buildPageMeta(
        string $title,
        string $description,
        string $canonicalUrl,
        string $type = 'website',
        array $schema = []
    ): array {
        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonicalUrl,
            'og' => [
                'title' => $title,
                'description' => $description,
                'url' => $canonicalUrl,
                'type' => $type,
                'site_name' => config('toolnest.site_name', 'ToolNest India'),
            ],
            'schema_json_ld' => $schema ?: [
                '@context' => 'https://schema.org',
                '@type' => 'WebApplication',
                'name' => $title,
                'description' => $description,
                'url' => $canonicalUrl,
                'applicationCategory' => 'UtilitiesApplication',
                'operatingSystem' => 'Any',
            ],
        ];
    }

    public function generateSitemapXml(string $baseUrl): string
    {
        $base = rtrim($baseUrl, '/');
        $urls = [
            ['loc' => $base . '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => $base . '/exams', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => $base . '/tools', 'priority' => '0.9', 'changefreq' => 'weekly'],
        ];

        foreach (Tool::where('is_active', true)->get() as $tool) {
            $urls[] = [
                'loc' => $base . '/tools/' . $tool->slug,
                'priority' => $tool->is_exam_priority ? '0.9' : '0.8',
                'changefreq' => 'weekly',
            ];
        }

        foreach (Exam::where('is_active', true)->get() as $exam) {
            $urls[] = [
                'loc' => $base . '/exams/' . $exam->slug,
                'priority' => '0.85',
                'changefreq' => 'weekly',
            ];
        }

        foreach (ContentArticle::where('status', 'published')->get() as $article) {
            $urls[] = [
                'loc' => $base . '/guides/' . $article->slug,
                'priority' => '0.75',
                'changefreq' => 'monthly',
            ];
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8');
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <changefreq>{$item['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$item['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return $xml;
    }
}
