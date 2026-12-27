<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogAuthor extends Model
{
    protected $fillable = ['user_id', 'display_name', 'slug', 'designation', 'bio', 'avatar_media_id', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(MediaLibrary::class, 'avatar_media_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }
}
