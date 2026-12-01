<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@nakala.test'],
            ['name' => 'Super Admin', 'password' => Hash::make('password'), 'status' => 'active', 'email_verified_at' => now()]
        );
        $admin->assignRole('Super Administrator');

        $manager = User::query()->firstOrCreate(
            ['email' => 'manager@nakala.test'],
            ['name' => 'Marketplace Manager', 'password' => Hash::make('password'), 'status' => 'active', 'email_verified_at' => now()]
        );
        $manager->assignRole('Marketplace Administrator');

        $customer = User::query()->firstOrCreate(
            ['email' => 'customer@nakala.test'],
            ['name' => 'Sample Customer', 'password' => Hash::make('password'), 'status' => 'active', 'email_verified_at' => now()]
        );
        $customer->assignRole('Customer');

        $publisher = Publisher::firstOrCreate(['slug' => 'nakala-publishing'], ['name' => 'Nakala Publishing', 'is_active' => true]);
        $author = Author::firstOrCreate(['slug' => 'jane-mwangi'], ['name' => 'Jane Mwangi', 'is_active' => true, 'is_featured' => true]);
        $cat = Category::firstOrCreate(['slug' => 'business'], ['name' => 'Business', 'is_active' => true, 'display_order' => 1]);

        $book = Book::firstOrCreate(['slug' => 'the-growth-mindset'], [
            'publisher_id' => $publisher->id,
            'title' => 'The Growth Mindset',
            'subtitle' => 'Building resilient businesses',
            'isbn' => '9780000000011',
            'sku' => 'NS-BK-0001',
            'language' => 'English',
            'format' => 'Paperback',
            'pages' => 240,
            'publication_year' => 2025,
            'description' => 'A practical guide to growth and leadership.',
            'cost_price' => 12000,
            'price' => 25000,
            'currency' => 'TZS',
            'status' => 'published',
            'availability' => 'in_stock',
            'is_featured' => true,
            'is_bestseller' => true,
            'is_new_arrival' => true,
            'published_at' => now(),
        ]);
        $book->authors()->syncWithoutDetaching([$author->id]);
        $book->categories()->syncWithoutDetaching([$cat->id]);

        Warehouse::firstOrCreate(['code' => 'WH-MAIN'], ['name' => 'Main Warehouse', 'type' => 'main', 'is_active' => true]);

        $this->call(SampleBooksSeeder::class);
        $this->call(DashboardDemoSeeder::class);
    }
}
