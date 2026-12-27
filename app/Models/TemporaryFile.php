<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemporaryFile extends Model
{
    protected $fillable = [
        'token',
        'user_id',
        'disk',
        'stored_path',
        'original_filename',
        'mime_type',
        'file_size_bytes',
        'sha256_hash',
        'purpose',
        'user_consented_save',
        'expires_at',
        'purged_at',
    ];

    protected function casts(): array
    {
        return [
            'user_consented_save' => 'boolean',
            'expires_at' => 'datetime',
            'purged_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return $this->purged_at !== null || $this->expires_at->isPast();
    }
}
