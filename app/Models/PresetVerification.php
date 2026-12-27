<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresetVerification extends Model
{
    protected $fillable = [
        'preset_version_id',
        'official_source_id',
        'verifier_id',
        'decision',
        'verification_notes',
        'verified_at',
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(PresetVersion::class, 'preset_version_id');
    }

    public function officialSource(): BelongsTo
    {
        return $this->belongsTo(OfficialSource::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifier_id');
    }
}
