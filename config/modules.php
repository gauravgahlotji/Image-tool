<?php

return [
    'modules' => [
        'ExamTools' => [
            'enabled' => true,
            'class' => \App\Modules\ExamTools\Module::class,
            'prefix' => 'exams',
            'priority' => 1,
        ],
        'ImageTools' => [
            'enabled' => true,
            'class' => \App\Modules\ImageTools\Module::class,
            'prefix' => 'tools/image',
            'priority' => 2,
        ],
        'PDFTools' => [
            'enabled' => true,
            'class' => \App\Modules\PDFTools\Module::class,
            'prefix' => 'tools/pdf',
            'priority' => 3,
        ],
        'DeveloperTools' => [
            'enabled' => true,
            'class' => \App\Modules\DeveloperTools\Module::class,
            'prefix' => 'tools/developer',
            'priority' => 4,
        ],
        'SEOTools' => [
            'enabled' => true,
            'class' => \App\Modules\SEOTools\Module::class,
            'prefix' => 'tools/seo',
            'priority' => 5,
        ],
        'TextTools' => [
            'enabled' => true,
            'class' => \App\Modules\TextTools\Module::class,
            'prefix' => 'tools/text',
            'priority' => 6,
        ],
        'CalculatorTools' => [
            'enabled' => true,
            'class' => \App\Modules\CalculatorTools\Module::class,
            'prefix' => 'tools/calculators',
            'priority' => 7,
        ],
        'CMS' => [
            'enabled' => true,
            'class' => \App\Modules\CMS\Module::class,
            'prefix' => 'cms',
            'priority' => 8,
        ],
    ],
];
