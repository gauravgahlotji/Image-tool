<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentSource extends Model
{
    protected $fillable = ['content_article_id', 'official_source_id', 'citation_title', 'citation_url', 'verified_on'];

    protected function casts(): array
    {
        return ['verified_on' => 'date'];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(ContentArticle::class, 'content_article_id');
    }
}
