<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * Canonical grouping of the order status enum into the lifecycle buckets
     * surfaced across the admin dashboard and analytics.
     *
     * @var array<string, list<string>>
     */
    public const STATUS_GROUPS = [
        'aw' => [OrderStatus::AwaitingPayment->value, OrderStatus::PendingPayment->value],
        'pr' => [OrderStatus::Confirmed->value, OrderStatus::Processing->value, OrderStatus::Picking->value, OrderStatus::Picked->value],
        'pk' => [OrderStatus::Packing->value, OrderStatus::Packed->value, OrderStatus::ReadyForDispatch->value],
        'tr' => [OrderStatus::AssignedToCourier->value, OrderStatus::Dispatched->value, OrderStatus::InTransit->value, OrderStatus::OutForDelivery->value],
        'dl' => [OrderStatus::Delivered->value, OrderStatus::Completed->value],
        'cx' => [OrderStatus::Cancelled->value, OrderStatus::ReturnRequested->value, OrderStatus::Returned->value, OrderStatus::Refunded->value],
        'fl' => [OrderStatus::DeliveryFailed->value],
    ];

    protected $fillable = ['order_number', 'user_id', 'customer_name', 'customer_email', 'customer_phone', 'status', 'payment_status', 'payment_method', 'currency', 'subtotal', 'discount_total', 'tax_total', 'delivery_total', 'grand_total', 'coupon_code', 'shipping_address', 'billing_address', 'delivery_instructions', 'delivery_method', 'warehouse_id', 'placed_at', 'paid_at', 'cancelled_at', 'cancel_reason', 'notes'];

    protected function casts(): array
    {
        return ['shipping_address' => 'array', 'billing_address' => 'array', 'subtotal' => 'decimal:2', 'discount_total' => 'decimal:2', 'tax_total' => 'decimal:2', 'delivery_total' => 'decimal:2', 'grand_total' => 'decimal:2', 'placed_at' => 'datetime', 'paid_at' => 'datetime', 'cancelled_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }
}
