<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PaymentGateway extends Model
{
    protected $fillable = [
        'code',
        'display_name',
        'is_enabled',
        'mode',
        'display_priority',
        'supported_methods',
        'encrypted_credentials',
        'webhook_url',
        'last_tested_at',
    ];

    protected $hidden = ['encrypted_credentials'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'supported_methods' => 'array',
            'last_tested_at' => 'datetime',
        ];
    }

    public function setCredentials(array $credentials): void
    {
        $this->encrypted_credentials = Crypt::encryptString(json_encode($credentials, JSON_THROW_ON_ERROR));
    }

    public function getDecryptedCredentials(): array
    {
        if (!$this->encrypted_credentials) {
            return [];
        }
        $decoded = json_decode(Crypt::decryptString($this->encrypted_credentials), true);
        return is_array($decoded) ? $decoded : [];
    }
}
