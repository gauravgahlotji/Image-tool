<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PresetVersion extends Model
{
    protected $fillable = [
        'exam_preset_id',
        'version_number',
        'official_source_id',
        'notification_date',
        'applicable_session_label',
        'status',
        'change_summary',
        'is_current',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'notification_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function preset(): BelongsTo
    {
        return $this->belongsTo(ExamPreset::class, 'exam_preset_id');
    }

    public function officialSource(): BelongsTo
    {
        return $this->belongsTo(OfficialSource::class);
    }

    public function rule(): HasOne
    {
        return $this->hasOne(PresetRule::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(PresetVerification::class);
    }
}
