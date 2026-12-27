<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentWebhookEvent extends Model
{
    protected $fillable = [
        'gateway_code',
        'event_id',
        'event_type',
        'signature_valid',
        'raw_payload',
        'headers_snapshot',
        'processing_status',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'signature_valid' => 'boolean',
            'headers_snapshot' => 'array',
            'processed_at' => 'datetime',
        ];
    }
}
