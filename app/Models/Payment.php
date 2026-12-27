<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'payment_order_id',
        'user_id',
        'gateway_code',
        'gateway_payment_id',
        'amount_paise',
        'currency',
        'payment_method',
        'status',
        'signature_verified',
        'raw_verification_payload',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'signature_verified' => 'boolean',
            'raw_verification_payload' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(PaymentOrder::class, 'payment_order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }
}
