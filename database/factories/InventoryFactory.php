<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Inventory;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'warehouse_id' => Warehouse::factory(),
            'on_hand' => fake()->numberBetween(10, 100),
            'reserved' => 0,
            'damaged' => 0,
            'quarantined' => 0,
            'incoming' => 0,
        ];
    }
}
