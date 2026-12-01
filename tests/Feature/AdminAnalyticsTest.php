<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Publisher;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('Super Administrator');

        return $admin;
    }

    private function makeOrder(array $attributes, Carbon $createdAt, ?Book $book = null): Order
    {
        $order = new Order(array_merge([
            'order_number' => 'NS-'.uniqid(),
            'customer_name' => 'Jane Customer',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '0700000000',
            'currency' => 'TZS',
            'shipping_address' => ['region' => 'Dar es Salaam', 'city' => 'Ilala'],
            'grand_total' => 0,
        ], $attributes));
        $order->created_at = $createdAt;
        $order->updated_at = $createdAt;
        $order->save();

        if ($book) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'book_title' => $book->title,
                'quantity' => 1,
                'unit_price' => (float) $order->grand_total,
                'line_total' => (float) $order->grand_total,
            ]);
        }

        return $order;
    }

    private function seedOrders(): Book
    {
        $publisher = Publisher::create(['name' => 'Pub', 'slug' => 'pub']);
        $category = Category::create(['name' => 'Business', 'slug' => 'business', 'is_active' => true]);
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

        $this->makeOrder(['status' => 'delivered', 'payment_status' => 'paid', 'grand_total' => 20000], Carbon::now()->subDays(2), $book);
        $this->makeOrder(['status' => 'processing', 'payment_status' => 'pending', 'grand_total' => 15000], Carbon::now()->subDays(3), $book);
        $this->makeOrder(['status' => 'delivered', 'payment_status' => 'paid', 'grand_total' => 10000], Carbon::now()->subDays(10), $book);
        // Outside the 30-day window — must never be counted.
        $this->makeOrder(['status' => 'cancelled', 'payment_status' => 'failed', 'grand_total' => 5000], Carbon::now()->subDays(40), $book);

        return $book;
    }

    public function test_analytics_endpoint_requires_permission(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $this->actingAs($customer)->getJson(route('admin.analytics.data'))->assertForbidden();
    }

    public function test_analytics_endpoint_requires_authentication(): void
    {
        $this->getJson(route('admin.analytics.data'))->assertUnauthorized();
    }

    public function test_analytics_rejects_invalid_filters(): void
    {
        $this->actingAs($this->admin())
            ->getJson(route('admin.analytics.data', ['range' => 'not-a-range']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('range');
    }

    public function test_analytics_aggregates_real_records(): void
    {
        $admin = $this->admin();
        $this->seedOrders();

        $response = $this->actingAs($admin)->getJson(route('admin.analytics.data', ['range' => '30d']));
        $response->assertOk();

        $response->assertJsonStructure([
            'filters', 'period', 'options',
            'kpis', 'trend', 'distributions', 'comparison', 'regions', 'activity', 'funnel', 'table', 'generatedAt',
        ]);

        $json = $response->json();
        $kpis = collect($json['kpis'])->keyBy('key');

        // Only the three orders inside the 30-day window are counted.
        $this->assertSame(3, $kpis['orders']['value']);
        $this->assertSame(2, $kpis['completed']['value']);
        $this->assertSame(1, $kpis['pending']['value']);
        // Revenue only counts paid orders: 20,000 + 10,000.
        $this->assertSame(30000.0, (float) $kpis['revenue']['value']);
        // Average order value across the two paid orders.
        $this->assertSame(15000.0, (float) $kpis['aov']['value']);

        // The trend series must reconcile with the KPI totals.
        $this->assertSame(3, array_sum($json['trend']['orders']));
        $this->assertSame(30000.0, round(array_sum($json['trend']['revenue']), 2));

        // Status distribution: two delivered, one processing, none cancelled.
        $statusKeys = $json['distributions']['status']['keys'];
        $statusCounts = array_combine($statusKeys, $json['distributions']['status']['counts']);
        $this->assertSame(2, $statusCounts['dl']);
        $this->assertSame(1, $statusCounts['pr']);
        $this->assertSame(0, $statusCounts['cx']);
        $this->assertSame(3, $json['distributions']['status']['total']);

        // Funnel: placed → paid → dispatched → delivered.
        $this->assertSame([3, 2, 2, 2], $json['funnel']['values']);

        // Detailed table totals match the paid revenue for the window.
        $this->assertSame(30000.0, (float) $json['table']['totalRevenue']);
        $this->assertNotEmpty($json['table']['rows']);
    }

    public function test_status_filter_restricts_the_dataset(): void
    {
        $admin = $this->admin();
        $this->seedOrders();

        $json = $this->actingAs($admin)
            ->getJson(route('admin.analytics.data', ['range' => '30d', 'status' => 'dl']))
            ->assertOk()
            ->json();

        $kpis = collect($json['kpis'])->keyBy('key');
        $this->assertSame(2, $kpis['orders']['value']);
        $this->assertSame(0, $kpis['pending']['value']);
        $this->assertSame('dl', $json['filters']['status']);
    }

    public function test_category_filter_restricts_the_dataset(): void
    {
        $admin = $this->admin();
        $this->seedOrders();

        $json = $this->actingAs($admin)
            ->getJson(route('admin.analytics.data', ['range' => '30d', 'category' => 'business']))
            ->assertOk()
            ->json();

        $kpis = collect($json['kpis'])->keyBy('key');
        $this->assertSame(3, $kpis['orders']['value']);
        $this->assertSame('business', $json['filters']['category']);

        // A category with no matching books yields an empty (non-fabricated) dataset.
        $empty = $this->actingAs($admin)
            ->getJson(route('admin.analytics.data', ['range' => '30d', 'category' => 'does-not-exist']))
            ->assertOk()
            ->json();

        $this->assertSame(0, collect($empty['kpis'])->keyBy('key')['orders']['value']);
    }

    public function test_admin_dashboard_renders_for_authorized_user(): void
    {
        $admin = $this->actingAs($this->admin());

        $admin->get('/admin')->assertOk();
        $admin->get(route('admin.orders'))->assertOk();
        $admin->get(route('admin.inventory'))->assertOk();
    }
}
