<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = ['source_path', 'target_url', 'status_code', 'is_active', 'hit_count', 'created_by'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
