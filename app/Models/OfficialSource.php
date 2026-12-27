<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OfficialSource extends Model
{
    protected $fillable = [
        'exam_id',
        'source_type',
        'title',
        'reference_number',
        'official_url',
        'published_date',
        'archived_pdf_path',
        'checksum_sha256',
        'excerpt_notes',
        'added_by',
    ];

    protected function casts(): array
    {
        return ['published_date' => 'date'];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function presetVersions(): HasMany
    {
        return $this->hasMany(PresetVersion::class);
    }
}
