<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $fillable = [
        'payment_id',
        'initiated_by',
        'gateway_refund_id',
        'amount_paise',
        'reason',
        'status',
        'gateway_response',
        'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'gateway_response' => 'array',
            'refunded_at' => 'datetime',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
