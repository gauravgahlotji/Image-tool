<?php

return [
    'site_name' => env('APP_NAME', 'ToolNest India'),
    'editorial_target_words' => 7000,
    'similarity_threshold_percent' => 18.0,
    'require_official_source_for_publish' => true,
    'private_disk' => env('TOOLNEST_PRIVATE_STORAGE_DISK', 'private_uploads'),
    'ad_excluded_contexts' => [
        'processing_controls',
        'download_action_area',
        'empty_search',
        'error_screen',
        'under_construction',
        'private_document_preview',
    ],
    'adsense' => [
        'enabled' => (bool) env('ADSENSE_ENABLED', false),
        'client_id' => env('ADSENSE_CLIENT_ID', ''),
    ],
];
