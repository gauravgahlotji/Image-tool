<?php

return [
    'default_limits' => [
        'image_max_mb' => (int) env('TOOLNEST_MAX_IMAGE_MB', 10),
        'pdf_max_mb' => (int) env('TOOLNEST_MAX_PDF_MB', 15),
        'pdf_max_pages' => (int) env('TOOLNEST_MAX_PDF_PAGES', 50),
        'temp_retention_minutes' => (int) env('TOOLNEST_TEMP_RETENTION_MINUTES', 45),
        'download_token_ttl_minutes' => (int) env('TOOLNEST_DOWNLOAD_TOKEN_TTL_MINUTES', 30),
    ],
    'catalog' => [
        // Developer (1-5)
        ['slug' => 'json-formatter', 'name' => 'JSON Formatter', 'category' => 'developer', 'module' => 'DeveloperTools', 'priority' => 20],
        ['slug' => 'base64-encoder-decoder', 'name' => 'Base64 Encoder/Decoder', 'category' => 'developer', 'module' => 'DeveloperTools', 'priority' => 21],
        ['slug' => 'url-encoder-decoder', 'name' => 'URL Encoder/Decoder', 'category' => 'developer', 'module' => 'DeveloperTools', 'priority' => 22],
        ['slug' => 'html-entity-converter', 'name' => 'HTML Entity Converter', 'category' => 'developer', 'module' => 'DeveloperTools', 'priority' => 23],
        ['slug' => 'uuid-generator', 'name' => 'UUID Generator', 'category' => 'developer', 'module' => 'DeveloperTools', 'priority' => 24],

        // SEO (6-10)
        ['slug' => 'meta-tag-generator', 'name' => 'Meta Tag Generator', 'category' => 'seo', 'module' => 'SEOTools', 'priority' => 30],
        ['slug' => 'meta-tag-analyzer', 'name' => 'Meta Tag Analyzer', 'category' => 'seo', 'module' => 'SEOTools', 'priority' => 31],
        ['slug' => 'robots-txt-generator', 'name' => 'Robots.txt Generator', 'category' => 'seo', 'module' => 'SEOTools', 'priority' => 32],
        ['slug' => 'xml-sitemap-generator', 'name' => 'XML Sitemap Generator', 'category' => 'seo', 'module' => 'SEOTools', 'priority' => 33],
        ['slug' => 'schema-generator', 'name' => 'Schema Generator', 'category' => 'seo', 'module' => 'SEOTools', 'priority' => 34],

        // Image (11-15) - Prioritized for Indian Exams
        ['slug' => 'indian-exam-photo-resizer', 'name' => 'Indian Exam Photo Resizer', 'category' => 'image', 'module' => 'ImageTools', 'priority' => 1],
        ['slug' => 'signature-resizer', 'name' => 'Signature Resizer', 'category' => 'image', 'module' => 'ImageTools', 'priority' => 2],
        ['slug' => 'image-compressor', 'name' => 'Image Compressor', 'category' => 'image', 'module' => 'ImageTools', 'priority' => 3],
        ['slug' => 'image-cropper', 'name' => 'Image Cropper', 'category' => 'image', 'module' => 'ImageTools', 'priority' => 4],
        ['slug' => 'image-format-converter', 'name' => 'JPG/PNG/WebP Converter', 'category' => 'image', 'module' => 'ImageTools', 'priority' => 5],

        // PDF (16-20)
        ['slug' => 'pdf-compressor', 'name' => 'PDF Compressor', 'category' => 'pdf', 'module' => 'PDFTools', 'priority' => 6],
        ['slug' => 'pdf-merger', 'name' => 'PDF Merger', 'category' => 'pdf', 'module' => 'PDFTools', 'priority' => 7],
        ['slug' => 'pdf-splitter', 'name' => 'PDF Splitter', 'category' => 'pdf', 'module' => 'PDFTools', 'priority' => 8],
        ['slug' => 'pdf-to-image', 'name' => 'PDF to Image', 'category' => 'pdf', 'module' => 'PDFTools', 'priority' => 9],
        ['slug' => 'image-to-pdf', 'name' => 'Image to PDF', 'category' => 'pdf', 'module' => 'PDFTools', 'priority' => 10],

        // Text & Calculators (21-25)
        ['slug' => 'word-counter', 'name' => 'Word Counter', 'category' => 'text', 'module' => 'TextTools', 'priority' => 40],
        ['slug' => 'case-converter', 'name' => 'Case Converter', 'category' => 'text', 'module' => 'TextTools', 'priority' => 41],
        ['slug' => 'duplicate-line-remover', 'name' => 'Duplicate Line Remover', 'category' => 'text', 'module' => 'TextTools', 'priority' => 42],
        ['slug' => 'age-calculator', 'name' => 'Age Calculator', 'category' => 'calculator', 'module' => 'CalculatorTools', 'priority' => 11],
        ['slug' => 'percentage-calculator', 'name' => 'Percentage Calculator', 'category' => 'calculator', 'module' => 'CalculatorTools', 'priority' => 12],
    ],
];
