<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    protected $fillable = [
        'page_id',
        'section_key',
        'block_type',
        'title',
        'block_data',
        'responsive_config',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'block_data' => 'array',
            'responsive_config' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
