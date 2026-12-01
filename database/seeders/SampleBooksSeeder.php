<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SampleBooksSeeder extends Seeder
{
    /**
     * Storefront showcase catalogue mirroring the reference "Best sellers" section.
     *
     * @var array<int, array<string, mixed>>
     */
    private const BOOKS = [
        [
            'slug' => 'sunrise-on-the-reaping',
            'title' => 'Sunrise on the Reaping',
            'subtitle' => 'A Hunger Games Novel',
            'author' => 'Suzanne Collins',
            'isbn' => '9780000000028',
            'sku' => 'NS-BK-0002',
            'price' => 63000,
            'sale_price' => 38000,
            'rating' => 4.8,
            'reviews' => 1240,
            'category' => 'fiction',
        ],
        [
            'slug' => 'the-let-them-theory',
            'title' => 'The Let Them Theory',
            'subtitle' => 'New York Times Bestseller',
            'author' => 'Mel Robbins',
            'isbn' => '9780000000029',
            'sku' => 'NS-BK-0003',
            'price' => 70000,
            'sale_price' => 42000,
            'rating' => 4.7,
            'reviews' => 986,
            'category' => 'business',
        ],
        [
            'slug' => 'forgotten-home-apothecary',
            'title' => 'Forgotten Home Apothecary',
            'subtitle' => '250 Powerful Remedies',
            'author' => 'Dr. Nicole Apelian',
            'isbn' => '9780000000030',
            'sku' => 'NS-BK-0004',
            'price' => 92000,
            'sale_price' => 55000,
            'rating' => 4.9,
            'reviews' => 412,
            'category' => 'education',
        ],
        [
            'slug' => 'atomic-habits',
            'title' => 'Atomic Habits',
            'subtitle' => 'Tiny Changes, Remarkable Results',
            'author' => 'James Clear',
            'isbn' => '9780000000031',
            'sku' => 'NS-BK-0005',
            'price' => 58000,
            'sale_price' => 35000,
            'rating' => 4.9,
            'reviews' => 3120,
            'category' => 'business',
        ],
        [
            'slug' => 'the-housemaid',
            'title' => 'The Housemaid',
            'subtitle' => 'A Novel',
            'author' => 'Freida McFadden',
            'isbn' => '9780000000032',
            'sku' => 'NS-BK-0006',
            'price' => 50000,
            'sale_price' => 30000,
            'rating' => 4.6,
            'reviews' => 874,
            'category' => 'fiction',
        ],
    ];

    /**
     * Reference category set used by the storefront "Browse by category" strip.
     *
     * @var array<int, array{0: string, 1: string}>
     */
    private const CATEGORIES = [
        ['academic', 'Academic'],
        ['education', 'Education'],
        ['business', 'Business'],
        ['fiction', 'Fiction'],
        ['religious', 'Religious'],
        ['children', "Children's"],
        ['tech', 'Technology'],
        ['law', 'Law'],
    ];

    public function run(): void
    {
        $publisher = Publisher::firstOrCreate(
            ['slug' => 'nakala-publishing'],
            ['name' => 'Nakala Publishing', 'is_active' => true]
        );

        foreach (self::CATEGORIES as $order => [$slug, $name]) {
            Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'is_active' => true, 'display_order' => $order + 1]
            );
        }

        $reviewerId = User::query()->where('email', 'customer@nakala.test')->value('id')
            ?? User::query()->value('id');

        $publishedAt = now();

        foreach (self::BOOKS as $data) {
            $author = Author::firstOrCreate(
                ['slug' => Str::slug($data['author'])],
                ['name' => $data['author'], 'is_active' => true, 'is_featured' => true]
            );
            $category = Category::firstOrCreate(['slug' => $data['category']], ['name' => ucfirst($data['category'])]);

            $book = Book::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'publisher_id' => $publisher->id,
                    'title' => $data['title'],
                    'subtitle' => $data['subtitle'],
                    'isbn' => $data['isbn'],
                    'sku' => $data['sku'],
                    'language' => 'English',
                    'format' => 'Paperback',
                    'publication_year' => 2025,
                    'description' => $data['subtitle'].' — a Nakala Supply title.',
                    'cost_price' => (int) round($data['sale_price'] * 0.5),
                    'price' => $data['price'],
                    'sale_price' => $data['sale_price'],
                    'currency' => 'TZS',
                    'status' => 'published',
                    'availability' => 'in_stock',
                    'is_featured' => true,
                    'is_bestseller' => true,
                    'is_new_arrival' => false,
                    'published_at' => $publishedAt,
                ]
            );

            $book->authors()->syncWithoutDetaching([$author->id]);
            $book->categories()->syncWithoutDetaching([$category->id]);

            $this->seedReviews($book, (float) $data['rating'], (int) $data['reviews'], $reviewerId);

            $publishedAt = $publishedAt->copy()->subMinute();
        }
    }

    /**
     * Seed approved reviews engineered to hit the target average and count.
     */
    private function seedReviews(Book $book, float $rating, int $count, ?int $userId): void
    {
        if (! $userId) {
            return;
        }

        DB::table('book_reviews')->where('book_id', $book->id)->delete();

        $fives = (int) round($count * ($rating - 4));
        $fours = max(0, $count - $fives);
        $now = now();

        $rows = [];
        foreach ([5 => $fives, 4 => $fours] as $stars => $total) {
            for ($i = 0; $i < $total; $i++) {
                $rows[] = [
                    'book_id' => $book->id,
                    'user_id' => $userId,
                    'order_id' => null,
                    'rating' => $stars,
                    'body' => null,
                    'is_verified_purchase' => true,
                    'status' => 'approved',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('book_reviews')->insert($chunk);
        }
    }
}
