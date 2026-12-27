<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresetRule extends Model
{
    protected $fillable = [
        'preset_version_id',
        'min_width_px',
        'max_width_px',
        'min_height_px',
        'max_height_px',
        'min_file_size_kb',
        'max_file_size_kb',
        'allowed_formats',
        'dpi_required',
        'aspect_ratio',
        'allow_manual_crop',
        'background_instructions',
        'live_capture_instructions',
        'candidate_notes',
    ];

    protected function casts(): array
    {
        return [
            'allowed_formats' => 'array',
            'allow_manual_crop' => 'boolean',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(PresetVersion::class, 'preset_version_id');
    }
}
