<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
        ],

        'private_uploads' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'visibility' => 'private',
            'throw' => true,
        ],

        'temporary_processing' => [
            'driver' => 'local',
            'root' => storage_path('app/temporary'),
            'visibility' => 'private',
            'throw' => true,
        ],

        'processed_outputs' => [
            'driver' => 'local',
            'root' => storage_path('app/processed'),
            'visibility' => 'private',
            'throw' => true,
        ],

        'exam_notifications' => [
            'driver' => 'local',
            'root' => storage_path('app/exam-notifications'),
            'visibility' => 'private',
            'throw' => true,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
            'throw' => false,
        ],
    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],
];
