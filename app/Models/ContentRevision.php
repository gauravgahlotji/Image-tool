<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentRevision extends Model
{
    protected $fillable = ['content_article_id', 'revision_number', 'editor_id', 'word_count', 'snapshot_json', 'change_note'];

    public function article(): BelongsTo
    {
        return $this->belongsTo(ContentArticle::class, 'content_article_id');
    }
}
