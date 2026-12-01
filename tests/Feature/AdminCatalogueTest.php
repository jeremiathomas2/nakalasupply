<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Publisher;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('Super Administrator');

        return $admin;
    }

    /**
     * Create a book without a factory, mirroring the analytics test's approach.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function makeBook(array $attributes = []): Book
    {
        static $sequence = 0;
        $sequence++;

        return Book::create(array_merge([
            'title' => 'Book '.$sequence,
            'slug' => 'book-'.$sequence,
            'sku' => 'SKU-'.$sequence,
            'price' => 10000,
            'currency' => 'TZS',
            'status' => 'published',
            'availability' => 'in_stock',
        ], $attributes));
    }

    private function stock(Book $book, int $onHand): Inventory
    {
        $warehouse = Warehouse::firstOrCreate(['code' => 'WH-1'], ['name' => 'Main']);

        return Inventory::create([
            'book_id' => $book->id,
            'warehouse_id' => $warehouse->id,
            'on_hand' => $onHand,
        ]);
    }

    public function test_catalogue_endpoint_requires_permission(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $this->actingAs($customer)->getJson(route('admin.catalogue.data'))->assertForbidden();
    }

    public function test_catalogue_endpoint_requires_authentication(): void
    {
        $this->getJson(route('admin.catalogue.data'))->assertUnauthorized();
    }

    public function test_catalogue_rejects_invalid_filters(): void
    {
        $this->actingAs($this->admin())
            ->getJson(route('admin.catalogue.data', ['sort' => 'not-a-column']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('sort');
    }

    public function test_catalogue_lists_books_with_summary_and_meta(): void
    {
        $admin = $this->admin();
        $this->makeBook(['title' => 'Published One', 'status' => 'published']);
        $this->makeBook(['status' => 'draft']);

        $response = $this->actingAs($admin)->getJson(route('admin.catalogue.data'));
        $response->assertOk();

        $response->assertJsonStructure([
            'filters', 'summary', 'options', 'can', 'rows', 'meta', 'generatedAt',
        ]);

        $json = $response->json();
        $this->assertSame(2, $json['summary']['total']);
        $this->assertSame(1, $json['summary']['published']);
        $this->assertCount(2, $json['rows']);
        $this->assertSame(2, $json['meta']['total']);
        $this->assertTrue($json['can']['create']);
        $this->assertTrue($json['can']['delete']);
    }

    public function test_catalogue_search_filters_rows(): void
    {
        $admin = $this->admin();
        $this->makeBook(['title' => 'Sunrise on the Reaping', 'sku' => 'NS-100']);
        $this->makeBook(['title' => 'Atomic Habits', 'sku' => 'NS-200']);

        $json = $this->actingAs($admin)
            ->getJson(route('admin.catalogue.data', ['q' => 'Atomic']))
            ->assertOk()
            ->json();

        $this->assertSame(1, $json['meta']['total']);
        $this->assertSame('Atomic Habits', $json['rows'][0]['title']);
    }

    public function test_catalogue_status_filter_restricts_rows(): void
    {
        $admin = $this->admin();
        $this->makeBook(['status' => 'published']);
        $this->makeBook(['status' => 'draft']);

        $json = $this->actingAs($admin)
            ->getJson(route('admin.catalogue.data', ['status' => 'draft']))
            ->assertOk()
            ->json();

        $this->assertSame(1, $json['meta']['total']);
        $this->assertSame('draft', $json['rows'][0]['status']);
    }

    public function test_catalogue_stock_filter_uses_on_hand_inventory(): void
    {
        $admin = $this->admin();
        $out = $this->makeBook(['title' => 'Out of stock', 'min_stock' => 5]);
        $low = $this->makeBook(['title' => 'Low stock', 'min_stock' => 5]);
        $healthy = $this->makeBook(['title' => 'Healthy', 'min_stock' => 5]);

        $this->stock($out, 0);
        $this->stock($low, 3);
        $this->stock($healthy, 50);

        $json = $this->actingAs($admin)
            ->getJson(route('admin.catalogue.data', ['stock' => 'low']))
            ->assertOk()
            ->json();

        $this->assertSame(1, $json['meta']['total']);
        $this->assertSame('Low stock', $json['rows'][0]['title']);

        $outJson = $this->actingAs($admin)
            ->getJson(route('admin.catalogue.data', ['stock' => 'out']))
            ->assertOk()
            ->json();

        $this->assertSame(1, $outJson['meta']['total']);
        $this->assertSame('Out of stock', $outJson['rows'][0]['title']);
    }

    public function test_catalogue_sorts_by_price_ascending(): void
    {
        $admin = $this->admin();
        $this->makeBook(['title' => 'Expensive', 'price' => 50000]);
        $this->makeBook(['title' => 'Cheap', 'price' => 5000]);

        $json = $this->actingAs($admin)
            ->getJson(route('admin.catalogue.data', ['sort' => 'price', 'dir' => 'asc']))
            ->assertOk()
            ->json();

        $this->assertSame('Cheap', $json['rows'][0]['title']);
        $this->assertSame('Expensive', $json['rows'][1]['title']);
    }

    public function test_catalogue_creates_a_book(): void
    {
        $admin = $this->admin();
        $author = Author::create(['name' => 'Ada Writer', 'slug' => 'ada-writer']);
        $category = Category::create(['name' => 'Business', 'slug' => 'business', 'is_active' => true]);
        $publisher = Publisher::create(['name' => 'Pub', 'slug' => 'pub']);
        Warehouse::create(['code' => 'WH-1', 'name' => 'Main']);

        $response = $this->actingAs($admin)->postJson(route('admin.catalogue.store'), [
            'title' => 'New Publication',
            'sku' => 'NS-NEW-1',
            'price' => 25000,
            'cost_price' => 15000,
            'status' => 'published',
            'availability' => 'in_stock',
            'author_id' => $author->id,
            'category_id' => $category->id,
            'publisher_id' => $publisher->id,
            'stock' => 20,
            'is_featured' => true,
        ]);

        $response->assertCreated()->assertJsonPath('message', 'created');

        $this->assertDatabaseHas('books', [
            'title' => 'New Publication',
            'sku' => 'NS-NEW-1',
            'status' => 'published',
        ]);

        $book = Book::where('sku', 'NS-NEW-1')->firstOrFail();
        $this->assertSame('new-publication', $book->slug);
        $this->assertSame($author->id, $book->authors()->first()->id);
        $this->assertSame($category->id, $book->categories()->first()->id);
        $this->assertSame(20, (int) $book->inventories()->sum('on_hand'));
    }

    public function test_catalogue_rejects_duplicate_sku_on_create(): void
    {
        $admin = $this->admin();
        $this->makeBook(['sku' => 'NS-DUP']);

        $this->actingAs($admin)->postJson(route('admin.catalogue.store'), [
            'title' => 'Duplicate',
            'sku' => 'NS-DUP',
            'price' => 1000,
            'status' => 'draft',
            'availability' => 'in_stock',
        ])->assertStatus(422)->assertJsonValidationErrors('sku');
    }

    public function test_catalogue_updates_a_book(): void
    {
        $admin = $this->admin();
        $book = $this->makeBook(['title' => 'Old Title', 'price' => 10000]);

        $this->actingAs($admin)->putJson(route('admin.catalogue.update', $book), [
            'title' => 'Fresh Title',
            'sku' => $book->sku,
            'price' => 30000,
            'status' => 'draft',
            'availability' => 'out_of_stock',
        ])->assertOk()->assertJsonPath('message', 'updated');

        $book->refresh();
        $this->assertSame('Fresh Title', $book->title);
        $this->assertSame('30000.00', $book->price);
        $this->assertSame('draft', $book->status);
    }

    public function test_catalogue_deletes_a_book(): void
    {
        $admin = $this->admin();
        $book = $this->makeBook();

        $this->actingAs($admin)
            ->deleteJson(route('admin.catalogue.destroy', $book))
            ->assertOk()
            ->assertJsonPath('message', 'deleted');

        $this->assertSoftDeleted('books', ['id' => $book->id]);
    }

    public function test_catalogue_stores_cover_images_from_urls(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->postJson(route('admin.catalogue.store'), [
            'title' => 'Linked Cover',
            'sku' => 'NS-IMG-1',
            'price' => 5000,
            'status' => 'draft',
            'availability' => 'in_stock',
            'front_image_url' => 'https://example.com/front.jpg',
            'back_image_url' => 'https://example.com/back.jpg',
        ]);

        $response->assertCreated()
            ->assertJsonPath('book.frontImage', 'https://example.com/front.jpg')
            ->assertJsonPath('book.backImage', 'https://example.com/back.jpg');

        $book = Book::where('sku', 'NS-IMG-1')->firstOrFail();

        $this->assertDatabaseHas('book_images', [
            'book_id' => $book->id,
            'path' => 'https://example.com/front.jpg',
            'is_primary' => true,
        ]);
        $this->assertDatabaseHas('book_images', [
            'book_id' => $book->id,
            'path' => 'https://example.com/back.jpg',
            'is_primary' => false,
        ]);
    }

    public function test_catalogue_uploads_a_cover_file(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.catalogue.store'), [
            'title' => 'Uploaded Cover',
            'sku' => 'NS-IMG-2',
            'price' => 5000,
            'status' => 'draft',
            'availability' => 'in_stock',
            'front_image_file' => UploadedFile::fake()->image('cover.jpg', 300, 450),
        ])->assertCreated();

        $book = Book::where('sku', 'NS-IMG-2')->firstOrFail();
        $image = $book->images()->where('is_primary', true)->firstOrFail();

        Storage::disk('public')->assertExists($image->path);
        $this->assertStringStartsWith('books/', $image->path);
    }

    public function test_catalogue_replaces_and_removes_cover_images(): void
    {
        $admin = $this->admin();
        $book = $this->makeBook(['sku' => 'NS-IMG-3']);

        $book->images()->create(['path' => 'https://old.example/a.jpg', 'is_primary' => true, 'sort_order' => 0]);

        $this->actingAs($admin)->putJson(route('admin.catalogue.update', $book), [
            'title' => $book->title,
            'sku' => $book->sku,
            'price' => 10000,
            'status' => 'draft',
            'availability' => 'in_stock',
            'front_image_url' => 'https://new.example/b.jpg',
        ])->assertOk();

        $this->assertDatabaseHas('book_images', ['book_id' => $book->id, 'path' => 'https://new.example/b.jpg', 'is_primary' => true]);
        $this->assertDatabaseMissing('book_images', ['book_id' => $book->id, 'path' => 'https://old.example/a.jpg']);

        $this->actingAs($admin)->putJson(route('admin.catalogue.update', $book), [
            'title' => $book->title,
            'sku' => $book->sku,
            'price' => 10000,
            'status' => 'draft',
            'availability' => 'in_stock',
            'front_image_url' => null,
        ])->assertOk();

        $this->assertDatabaseMissing('book_images', ['book_id' => $book->id, 'is_primary' => true]);
    }

    public function test_catalogue_rejects_invalid_cover_input(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->postJson(route('admin.catalogue.store'), [
            'title' => 'Bad Cover',
            'sku' => 'NS-IMG-4',
            'price' => 1000,
            'status' => 'draft',
            'availability' => 'in_stock',
            'front_image_url' => 'not-a-url',
        ])->assertStatus(422)->assertJsonValidationErrors('front_image_url');

        $this->actingAs($admin)->post(route('admin.catalogue.store'), [
            'title' => 'Bad File',
            'sku' => 'NS-IMG-5',
            'price' => 1000,
            'status' => 'draft',
            'availability' => 'in_stock',
            'back_image_file' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors('back_image_file');
    }

    public function test_catalogue_crud_requires_permission(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $manager = User::factory()->create();
        $manager->assignRole('Inventory Manager'); // catalogue.view only.

        $book = $this->makeBook();

        $this->actingAs($manager)->postJson(route('admin.catalogue.store'), [
            'title' => 'Nope',
            'sku' => 'NS-NOPE',
            'price' => 1000,
            'status' => 'draft',
            'availability' => 'in_stock',
        ])->assertForbidden();

        $this->actingAs($manager)->putJson(route('admin.catalogue.update', $book), [
            'title' => 'Nope',
            'sku' => $book->sku,
            'price' => 1000,
            'status' => 'draft',
            'availability' => 'in_stock',
        ])->assertForbidden();

        $this->actingAs($manager)
            ->deleteJson(route('admin.catalogue.destroy', $book))
            ->assertForbidden();
    }

    public function test_admin_catalogue_page_renders(): void
    {
        $admin = $this->actingAs($this->admin());

        $admin->get('/admin')->assertOk();

        $page = $admin->get(route('admin.catalogue'));
        $page->assertOk();

        // The SPA toolbar, its delegated click ids, the confirm dialog and the cover
        // image inputs must ship with the page.
        foreach (['id="cat-add"', 'id="cat-export"', 'id="cat-refresh"', 'id="cat-reset"', 'data-catalogue-form', 'id="m-confirm-ok"', 'name="front_image_url"', 'name="back_image_url"', 'name="front_image_file"', 'name="back_image_file"'] as $needle) {
            $page->assertSee($needle, false);
        }
    }
}
