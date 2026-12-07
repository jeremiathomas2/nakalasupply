<?php

namespace Database\Factories;

use App\Enums\BookAvailability;
use App\Enums\BookStatus;
use App\Models\Book;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'publisher_id' => Publisher::factory(),
            'title' => $title,
            'subtitle' => fake()->sentence(5),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 99999),
            'isbn' => fake()->unique()->isbn13(),
            'sku' => 'NS-'.strtoupper(fake()->unique()->bothify('??-####')),
            'language' => 'English',
            'format' => 'Paperback',
            'pages' => fake()->numberBetween(120, 480),
            'description' => fake()->paragraph(),
            'cost_price' => 10000,
            'price' => 25000,
            'sale_price' => null,
            'currency' => 'TZS',
            'status' => BookStatus::Published->value,
            'availability' => BookAvailability::InStock->value,
            'min_stock' => 5,
            'published_at' => now(),
        ];
    }

    /**
     * Mark the book as a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => BookStatus::Draft->value,
            'published_at' => null,
        ]);
    }
}
