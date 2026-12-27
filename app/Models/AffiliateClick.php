<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateClick extends Model
{
    public $timestamps = false;

    protected $fillable = ['affiliate_campaign_id', 'affiliate_placement_id', 'source_path', 'ip_hash', 'user_agent_hash', 'clicked_at'];

    protected function casts(): array
    {
        return ['clicked_at' => 'datetime'];
    }
}
