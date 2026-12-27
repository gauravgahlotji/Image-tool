<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageRevision extends Model
{
    protected $fillable = ['page_id', 'revision_number', 'editor_id', 'page_snapshot', 'sections_snapshot', 'note'];

    protected function casts(): array
    {
        return [
            'page_snapshot' => 'array',
            'sections_snapshot' => 'array',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
