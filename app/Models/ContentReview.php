<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentReview extends Model
{
    protected $fillable = [
        'content_article_id',
        'reviewer_id',
        'decision',
        'checked_similarity_percent',
        'originality_verified',
        'official_sources_checked',
        'review_notes',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'originality_verified' => 'boolean',
            'official_sources_checked' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(ContentArticle::class, 'content_article_id');
    }
}
