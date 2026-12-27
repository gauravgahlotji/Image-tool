<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ExamCmsLink extends Model
{
    protected $fillable = ['exam_id', 'linkable_type', 'linkable_id', 'relation_type', 'sort_order'];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }
}
