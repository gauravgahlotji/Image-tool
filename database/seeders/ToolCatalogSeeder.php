<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'image', 'name' => 'Indian Exam Image Tools', 'description' => 'Photo, signature, and document image preparation tools.', 'sort_order' => 1],
            ['slug' => 'pdf', 'name' => 'Indian Exam PDF Suite', 'description' => 'Compress, merge, split, and prepare official PDF uploads.', 'sort_order' => 2],
            ['slug' => 'calculator', 'name' => 'Exam Calculators', 'description' => 'Exam cut-off age and percentage/CGPA calculators.', 'sort_order' => 3],
            ['slug' => 'developer', 'name' => 'Developer Utilities', 'description' => 'JSON, Base64, URL, HTML Entity, and UUID utilities.', 'sort_order' => 4],
            ['slug' => 'seo', 'name' => 'SEO Utilities', 'description' => 'Meta tag, robots.txt, XML sitemap, and JSON-LD schema builders.', 'sort_order' => 5],
            ['slug' => 'text', 'name' => 'Text Utilities', 'description' => 'Word counter, case converter, and duplicate line cleaner.', 'sort_order' => 6],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $catMap[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
        }

        $handlerMap = [
            'ImageTools' => 'App\\Modules\\ImageTools\\Services\\ImageToolService',
            'PDFTools' => 'App\\Modules\\PDFTools\\Services\\PdfToolService',
            'DeveloperTools' => 'App\\Modules\\DeveloperTools\\Services\\DeveloperToolService',
            'SEOTools' => 'App\\Modules\\SEOTools\\Services\\SeoToolService',
            'TextTools' => 'App\\Modules\\TextTools\\Services\\TextToolService',
            'CalculatorTools' => 'App\\Modules\\CalculatorTools\\Services\\CalculatorToolService',
        ];

        foreach (config('tools.catalog', []) as $item) {
            Tool::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $catMap[$item['category']]->id,
                    'name' => $item['name'],
                    'module_name' => $item['module'],
                    'handler_class' => $handlerMap[$item['module']],
                    'short_description' => "Production utility for {$item['name']} tailored for Indian students, applicants, and creators.",
                    'is_exam_priority' => in_array($item['category'], ['image', 'pdf', 'calculator'], true),
                    'is_premium' => false,
                    'is_active' => true,
                    'sort_order' => $item['priority'],
                ]
            );
        }
    }
}
