<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['order_id', 'user_id', 'provider', 'method', 'amount', 'currency', 'internal_reference', 'provider_reference', 'status', 'request_payload', 'response_payload', 'paid_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'request_payload' => 'array', 'response_payload' => 'array', 'paid_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
