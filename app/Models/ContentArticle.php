<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentArticle extends Model
{
    protected $fillable = [
        'content_uid',
        'article_type',
        'tool_id',
        'exam_id',
        'slug',
        'title',
        'meta_title',
        'meta_description',
        'canonical_url',
        'schema_json_ld',
        'introduction',
        'purpose_benefits',
        'indian_exam_use_cases',
        'exam_instructions',
        'file_specifications',
        'step_by_step_guide',
        'common_mistakes',
        'troubleshooting',
        'privacy_information',
        'faqs',
        'body_html',
        'word_count',
        'similarity_score',
        'status',
        'last_verified_date',
        'next_review_reminder_date',
        'author_id',
        'approved_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'schema_json_ld' => 'array',
            'faqs' => 'array',
            'last_verified_date' => 'date',
            'next_review_reminder_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function sources(): HasMany
    {
        return $this->hasMany(ContentSource::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ContentReview::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ContentRevision::class)->orderByDesc('revision_number');
    }
}
