<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MediaLibrary extends Model
{
    use SoftDeletes;

    protected $table = 'media_library';

    protected $fillable = [
        'media_uuid',
        'disk',
        'file_path',
        'original_name',
        'mime_type',
        'file_size_bytes',
        'width_px',
        'height_px',
        'alt_text',
        'caption',
        'category',
        'sha256_hash',
        'uploaded_by',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function publicUrl(): string
    {
        return Storage::disk($this->disk)->url($this->file_path);
    }
}
