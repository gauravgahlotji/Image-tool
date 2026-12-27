<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tool extends Model
{
    protected $fillable = [
        'category_id',
        'slug',
        'name',
        'module_name',
        'handler_class',
        'short_description',
        'is_exam_priority',
        'is_premium',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_exam_priority' => 'boolean',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(ToolSetting::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(ContentArticle::class);
    }
}
