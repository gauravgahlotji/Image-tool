<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamPreset extends Model
{
    protected $fillable = [
        'exam_id',
        'exam_session_id',
        'document_type_id',
        'preset_code',
        'title',
        'processing_mode',
        'preset_status',
        'current_version_number',
        'last_verified_date',
        'expiry_date',
        'published_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'last_verified_date' => 'date',
            'expiry_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class, 'exam_session_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PresetVersion::class)->orderByDesc('version_number');
    }

    public function currentVersion(): HasOne
    {
        return $this->hasOne(PresetVersion::class)->where('is_current', true);
    }

    public function changeLogs(): HasMany
    {
        return $this->hasMany(PresetChangeLog::class)->orderByDesc('created_at');
    }
}
