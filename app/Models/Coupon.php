<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'name', 'type', 'value', 'min_order_amount', 'max_discount_amount', 'starts_at', 'ends_at', 'usage_limit', 'used_count', 'is_active'];

    protected function casts(): array
    {
        return ['value' => 'decimal:2', 'min_order_amount' => 'decimal:2', 'max_discount_amount' => 'decimal:2', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_active' => 'boolean'];
    }
}
