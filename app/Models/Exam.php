<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = [
        'exam_board_id',
        'exam_category_id',
        'slug',
        'name',
        'short_name',
        'summary',
        'official_portal_url',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(ExamBoard::class, 'exam_board_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExamCategory::class, 'exam_category_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ExamSession::class);
    }

    public function presets(): HasMany
    {
        return $this->hasMany(ExamPreset::class);
    }

    public function officialSources(): HasMany
    {
        return $this->hasMany(OfficialSource::class);
    }
}
