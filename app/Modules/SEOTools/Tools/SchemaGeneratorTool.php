<?php

namespace App\Modules\SEOTools\Tools;

use App\Core\ToolInterface;

class SchemaGeneratorTool implements ToolInterface
{
    public function slug(): string { return 'schema-generator'; }
    public function name(): string { return 'Schema Generator'; }
    public function category(): string { return 'seo'; }
    public function module(): string { return 'SEOTools'; }
    public function description(): string { return 'Generate JSON-LD structured data for Articles, FAQs, and WebApplications.'; }

    public function execute(array $input): array
    {
        $type = (string) ($input['schema_type'] ?? 'WebApplication');
        $name = (string) ($input['name'] ?? 'ToolNest India');
        $url = (string) ($input['url'] ?? 'https://toolnest.in');
        $desc = (string) ($input['description'] ?? '');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $type,
            'name' => $name,
            'url' => $url,
            'description' => $desc,
        ];

        $json = json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        return [
            'valid' => true,
            'output' => "<script type=\"application/ld+json\">\n{$json}\n</script>",
        ];
    }
}
