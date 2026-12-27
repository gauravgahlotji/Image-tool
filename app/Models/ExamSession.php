<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSession extends Model
{
    protected $fillable = [
        'exam_id',
        'session_code',
        'label',
        'exam_year',
        'notification_date',
        'application_start_date',
        'application_end_date',
        'is_current',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'notification_date' => 'date',
            'application_start_date' => 'date',
            'application_end_date' => 'date',
            'is_current' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function presets(): HasMany
    {
        return $this->hasMany(ExamPreset::class);
    }
}
