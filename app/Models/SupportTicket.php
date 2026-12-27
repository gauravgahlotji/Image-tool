<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    protected $fillable = ['ticket_number', 'user_id', 'email', 'subject', 'category', 'priority', 'status', 'message', 'admin_reply', 'assigned_to'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
