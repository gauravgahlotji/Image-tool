<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignSection extends Model
{
    protected $fillable = ['section_key', 'zone', 'name', 'desktop_settings', 'mobile_settings', 'blocks_data', 'is_active'];

    protected function casts(): array
    {
        return [
            'desktop_settings' => 'array',
            'mobile_settings' => 'array',
            'blocks_data' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
