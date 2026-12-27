<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Affiliate extends Model
{
    protected $fillable = ['network_name', 'product_name', 'affiliate_url', 'disclosure_label', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(AffiliateCampaign::class);
    }
}
