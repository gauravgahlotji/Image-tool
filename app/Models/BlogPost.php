<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'blog_category_id',
        'blog_author_id',
        'featured_media_id',
        'title',
        'slug',
        'excerpt',
        'content_html',
        'content_blocks',
        'table_of_contents',
        'faqs',
        'status',
        'allow_comments',
        'enable_social_sharing',
        'view_count',
        'share_count',
        'scheduled_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'content_blocks' => 'array',
            'table_of_contents' => 'array',
            'faqs' => 'array',
            'allow_comments' => 'boolean',
            'enable_social_sharing' => 'boolean',
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(BlogAuthor::class, 'blog_author_id');
    }

    public function featuredMedia(): BelongsTo
    {
        return $this->belongsTo(MediaLibrary::class, 'featured_media_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tags');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class)->orderByDesc('created_at');
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(BlogComment::class)->where('status', 'approved')->whereNull('parent_id')->orderByDesc('created_at');
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(SeoMetadata::class, 'seoable');
    }

    public function linkedExams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'exam_cms_links', 'linkable_id', 'exam_id')
            ->wherePivot('linkable_type', self::class)
            ->withPivot(['relation_type', 'sort_order']);
    }
}
