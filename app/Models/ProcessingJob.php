<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessingJob extends Model
{
    protected $fillable = [
        'job_uuid',
        'user_id',
        'tool_id',
        'exam_preset_id',
        'input_file_id',
        'output_file_id',
        'status',
        'output_metrics',
        'error_message',
        'duration_ms',
    ];

    protected function casts(): array
    {
        return ['output_metrics' => 'array'];
    }

    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function examPreset(): BelongsTo
    {
        return $this->belongsTo(ExamPreset::class);
    }

    public function outputFile(): BelongsTo
    {
        return $this->belongsTo(TemporaryFile::class, 'output_file_id');
    }
}
