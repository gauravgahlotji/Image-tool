<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageTemplate extends Model
{
    protected $fillable = ['slug', 'name', 'view_name', 'description', 'layout_defaults', 'is_active'];

    protected function casts(): array
    {
        return [
            'layout_defaults' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }
}
