<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_books_page_loads(): void
    {
        $this->get('/books')->assertOk();
    }

    public function test_can_add_book_to_cart_and_checkout(): void
    {
        $publisher = Publisher::create(['name' => 'Pub', 'slug' => 'pub']);
        $category = Category::create(['name' => 'Cat', 'slug' => 'cat']);
        $book = Book::create([
            'publisher_id' => $publisher->id,
            'title' => 'Test Book',
            'slug' => 'test-book',
            'sku' => 'SKU-1',
            'price' => 10000,
            'currency' => 'TZS',
            'status' => 'published',
            'availability' => 'in_stock',
        ]);
        $book->categories()->attach($category->id);

        $this->post('/cart/add', ['book_id' => $book->id, 'quantity' => 2])->assertRedirect();
        $this->assertDatabaseCount('cart_items', 1);
        $carts = \App\Models\Cart::all();
        $this->assertCount(1, $carts);
        $resp = $this->get('/cart');
        $resp->assertOk();
        $carts2 = \App\Models\Cart::with('items')->get();
        $this->assertSame(1, $carts2->count(), 'carts:'.json_encode($carts2->map(fn($c)=>['id'=>$c->id,'sid'=>$c->session_id,'items'=>$c->items->count()])->values()));
        $resp->assertSee('Test Book');

        $response = $this->post('/checkout', [
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '0700000000',
            'region' => 'Dar es Salaam',
            'district' => 'Ilala',
            'street' => 'Main St',
            'payment_method' => 'cod',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['customer_email' => 'john@example.com', 'payment_method' => 'cod']);
        $this->assertDatabaseHas('order_items', ['book_id' => $book->id, 'quantity' => 2]);
        $this->assertDatabaseHas('payments', ['method' => 'cod', 'status' => 'pending']);
    }

    public function test_admin_dashboard_requires_auth(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }
}