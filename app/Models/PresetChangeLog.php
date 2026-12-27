<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresetChangeLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'exam_preset_id',
        'preset_version_id',
        'actor_id',
        'action',
        'before_payload',
        'after_payload',
        'ip_address',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'before_payload' => 'array',
            'after_payload' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function preset(): BelongsTo
    {
        return $this->belongsTo(ExamPreset::class, 'exam_preset_id');
    }
}
