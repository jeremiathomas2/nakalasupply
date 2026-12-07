<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'NS-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => '0700000000',
            'status' => OrderStatus::Processing->value,
            'payment_status' => PaymentStatus::Pending->value,
            'payment_method' => 'cod',
            'currency' => 'TZS',
            'subtotal' => 25000,
            'discount_total' => 0,
            'tax_total' => 0,
            'delivery_total' => 5000,
            'grand_total' => 30000,
            'shipping_address' => ['region' => 'Dar es Salaam', 'district' => 'Ilala'],
            'delivery_method' => 'standard',
            'placed_at' => now(),
        ];
    }

    /**
     * Mark the order as paid and delivered.
     */
    public function deliveredAndPaid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => OrderStatus::Delivered->value,
            'payment_status' => PaymentStatus::Paid->value,
            'paid_at' => now(),
        ]);
    }
}
