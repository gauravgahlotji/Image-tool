<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamBoard extends Model
{
    protected $fillable = ['code', 'name', 'short_name', 'official_website', 'jurisdiction', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }
}
