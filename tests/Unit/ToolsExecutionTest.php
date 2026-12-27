<?php

namespace Tests\Unit;

use App\Core\ToolManager;
use App\Core\ToolRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToolsExecutionTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_25_tools_are_registered(): void
    {
        $registry = app(ToolRegistry::class);
        $this->assertCount(25, $registry->all());
    }

    public function test_developer_seo_text_and_calculator_tools_execute_accurately(): void
    {
        $manager = app(ToolManager::class);

        $json = $manager->run('json-formatter', ['content' => '{"exam":"UPSC"}', 'mode' => 'pretty']);
        $this->assertTrue($json['valid']);
        $this->assertStringContainsString('"exam": "UPSC"', $json['output']);

        $b64 = $manager->run('base64-encoder-decoder', ['content' => 'ToolNest', 'action' => 'encode']);
        $this->assertSame('VG9vbE5lc3Q=', $b64['output']);

        $url = $manager->run('url-encoder-decoder', ['content' => 'SSC CGL 2026', 'action' => 'encode']);
        $this->assertSame('SSC%20CGL%202026', $url['output']);

        $html = $manager->run('html-entity-converter', ['content' => '<b>UPSC</b>', 'action' => 'encode']);
        $this->assertSame('&lt;b&gt;UPSC&lt;/b&gt;', $html['output']);

        $uuid = $manager->run('uuid-generator', ['count' => 3]);
        $this->assertCount(3, $uuid['uuids']);

        $meta = $manager->run('meta-tag-generator', ['title' => 'ToolNest', 'description' => 'Exam prep']);
        $this->assertStringContainsString('<title>ToolNest</title>', $meta['output']);

        $analyzer = $manager->run('meta-tag-analyzer', ['html' => '<title>ToolNest India Official Guide</title>']);
        $this->assertGreaterThan(10, $analyzer['title_length']);

        $robots = $manager->run('robots-txt-generator', ['user_agent' => '*', 'disallow_paths' => '/admin']);
        $this->assertStringContainsString('Disallow: /admin', $robots['output']);

        $sitemap = $manager->run('xml-sitemap-generator', ['urls' => 'https://toolnest.in/tools']);
        $this->assertStringContainsString('<loc>https://toolnest.in/tools</loc>', $sitemap['output']);

        $schema = $manager->run('schema-generator', ['name' => 'ToolNest']);
        $this->assertStringContainsString('application/ld+json', $schema['output']);

        $words = $manager->run('word-counter', ['content' => 'Indian exam preparation tool']);
        $this->assertSame(4, $words['words']);

        $case = $manager->run('case-converter', ['content' => 'upsc civil services', 'mode' => 'upper']);
        $this->assertSame('UPSC CIVIL SERVICES', $case['output']);

        $dedup = $manager->run('duplicate-line-remover', ['content' => "SSC\nUPSC\nSSC"]);
        $this->assertSame(2, $dedup['unique_count']);

        $age = $manager->run('age-calculator', ['date_of_birth' => '2000-01-01', 'as_of_date' => '2026-01-01']);
        $this->assertSame(26, $age['years']);

        $pct = $manager->run('percentage-calculator', ['mode' => 'marks', 'obtained' => 450, 'total' => 500]);
        $this->assertSame(90.0, $pct['percentage']);
    }
}
