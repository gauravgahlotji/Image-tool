<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentOrder extends Model
{
    protected $fillable = [
        'order_number',
        'idempotency_key',
        'user_id',
        'plan_id',
        'gateway_code',
        'gateway_mode',
        'gateway_order_id',
        'amount_paise',
        'currency',
        'status',
        'gateway_metadata',
    ];

    protected function casts(): array
    {
        return ['gateway_metadata' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
