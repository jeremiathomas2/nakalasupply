<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Delivery extends Model
{
    protected $fillable = ['order_id', 'tracking_number', 'delivery_method', 'driver_id', 'status', 'recipient_name', 'recipient_phone', 'delivery_address', 'delivery_instructions', 'assigned_at', 'dispatched_at', 'delivered_at', 'failed_at', 'failure_reason', 'proof_type', 'proof_path', 'recipient_signature_name', 'notes'];

    protected function casts(): array
    {
        return ['delivery_address' => 'array', 'assigned_at' => 'datetime', 'dispatched_at' => 'datetime', 'delivered_at' => 'datetime', 'failed_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(DeliveryStatusHistory::class)->latest();
    }
}
