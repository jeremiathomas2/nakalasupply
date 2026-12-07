<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminResourceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('Super Administrator');

        return $admin;
    }

    private function inventoryManager(): User
    {
        $this->seed(RolePermissionSeeder::class);

        $manager = User::factory()->create();
        $manager->assignRole('Inventory Manager');

        return $manager;
    }

    public function test_resource_endpoints_require_authentication(): void
    {
        $this->getJson(route('admin.resources.index', ['resource' => 'authors']))
            ->assertUnauthorized();

        $this->postJson(route('admin.resources.store', ['resource' => 'authors']), [])
            ->assertUnauthorized();
    }

    public function test_resource_index_returns_schema_rows_and_permissions(): void
    {
        $admin = $this->admin();
        Author::factory()->create(['name' => 'Chinua Achebe', 'slug' => 'chinua-achebe']);

        $response = $this->actingAs($admin)->getJson(
            route('admin.resources.index', ['resource' => 'authors'])
        );

        $response->assertOk()
            ->assertJsonStructure([
                'resource' => ['key', 'singular', 'columns', 'fields'],
                'can' => ['create', 'update', 'delete'],
                'rows' => [['id', 'values', 'labels']],
                'meta' => ['page', 'per', 'total', 'lastPage'],
            ])
            ->assertJsonPath('resource.key', 'authors')
            ->assertJsonPath('can.create', true)
            ->assertJsonPath('can.update', true)
            ->assertJsonPath('can.delete', true)
            ->assertJsonPath('rows.0.values.name', 'Chinua Achebe')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_resource_index_is_forbidden_without_the_module_permission(): void
    {
        $manager = $this->inventoryManager();

        $this->actingAs($manager)
            ->getJson(route('admin.resources.index', ['resource' => 'authors']))
            ->assertForbidden();

        $this->actingAs($manager)
            ->postJson(route('admin.resources.store', ['resource' => 'authors']), [
                'name' => 'Blocked Author',
                'slug' => 'blocked-author',
            ])
            ->assertForbidden();
    }

    public function test_resource_creates_updates_and_deletes_an_author(): void
    {
        $admin = $this->admin();

        $created = $this->actingAs($admin)->postJson(
            route('admin.resources.store', ['resource' => 'authors']),
            [
                'name' => 'Ngugi wa Thiong\'o',
                'slug' => 'ngugi-wa-thiongo',
                'country' => 'Kenya',
                'website' => 'https://example.test/ngugi',
                'social_links' => json_encode(['x' => 'https://x.com/ngugi']),
                'is_featured' => 1,
                'is_active' => 1,
            ]
        );

        $created->assertCreated()->assertJsonPath('row.values.name', 'Ngugi wa Thiong\'o');

        $author = Author::firstOrFail();
        $this->assertSame(['x' => 'https://x.com/ngugi'], $author->social_links);
        $this->assertTrue($author->is_featured);

        $this->actingAs($admin)->getJson(
            route('admin.resources.show', ['resource' => 'authors', 'id' => $author->id])
        )->assertOk()->assertJsonPath('row.values.name', 'Ngugi wa Thiong\'o');

        $this->actingAs($admin)->putJson(
            route('admin.resources.update', ['resource' => 'authors', 'id' => $author->id]),
            [
                'name' => 'Ngugi wa Thiong\'o (Updated)',
                'slug' => 'ngugi-wa-thiongo',
                'is_active' => 0,
            ]
        )->assertOk()->assertJsonPath('row.values.name', 'Ngugi wa Thiong\'o (Updated)');

        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'name' => 'Ngugi wa Thiong\'o (Updated)',
            'is_active' => false,
        ]);

        $this->actingAs($admin)->deleteJson(
            route('admin.resources.destroy', ['resource' => 'authors', 'id' => $author->id])
        )->assertOk();

        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }

    public function test_resource_update_ignores_the_current_record_for_unique_rules(): void
    {
        $admin = $this->admin();
        $author = Author::factory()->create(['slug' => 'existing-slug']);

        $this->actingAs($admin)->putJson(
            route('admin.resources.update', ['resource' => 'authors', 'id' => $author->id]),
            ['name' => 'Renamed Author', 'slug' => 'existing-slug']
        )->assertOk();

        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'name' => 'Renamed Author',
        ]);
    }

    public function test_resource_validation_rejects_duplicate_unique_values(): void
    {
        $admin = $this->admin();
        Author::factory()->create(['slug' => 'taken-slug']);

        $this->actingAs($admin)->postJson(
            route('admin.resources.store', ['resource' => 'authors']),
            ['name' => 'Another Author', 'slug' => 'taken-slug']
        )->assertUnprocessable()->assertJsonValidationErrors('slug');
    }

    public function test_resource_syncs_belongs_to_many_relations_for_books(): void
    {
        $admin = $this->admin();
        $author = Author::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->postJson(
            route('admin.resources.store', ['resource' => 'books']),
            [
                'title' => 'Things Fall Apart',
                'slug' => 'things-fall-apart',
                'sku' => 'NS-BK-TFA',
                'price' => '25000',
                'status' => 'draft',
                'availability' => 'in_stock',
                'language' => 'English',
                'format' => 'Paperback',
                'authors' => [$author->id],
                'categories' => [$category->id],
            ]
        );

        $response->assertCreated();

        $book = Book::firstOrFail();
        $this->assertDatabaseHas('book_author', ['book_id' => $book->id, 'author_id' => $author->id]);
        $this->assertDatabaseHas('book_category', ['book_id' => $book->id, 'category_id' => $category->id]);

        $this->actingAs($admin)->putJson(
            route('admin.resources.update', ['resource' => 'books', 'id' => $book->id]),
            [
                'title' => 'Things Fall Apart',
                'slug' => 'things-fall-apart',
                'sku' => 'NS-BK-TFA',
                'price' => '27000',
                'status' => 'draft',
                'availability' => 'in_stock',
                'authors' => [],
                'categories' => [$category->id],
            ]
        )->assertOk();

        $this->assertDatabaseMissing('book_author', ['book_id' => $book->id]);
    }

    public function test_resource_hashes_user_passwords_and_syncs_roles(): void
    {
        $admin = $this->admin();
        $role = Role::findByName('Order Manager', 'web');

        $response = $this->actingAs($admin)->postJson(
            route('admin.resources.store', ['resource' => 'users']),
            [
                'name' => 'New Operator',
                'email' => 'operator@example.test',
                'status' => 'active',
                'password' => 'secret-password',
                'roles' => [$role->id],
            ]
        );

        $response->assertCreated();

        $user = User::where('email', 'operator@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('secret-password', $user->password));
        $this->assertTrue($user->hasRole('Order Manager'));
        $response->assertJsonMissingPath('row.values.password');
    }

    public function test_resource_configuration_matches_the_database_schema(): void
    {
        foreach (config('admin_resources.resources') as $key => $definition) {
            $model = new $definition['model'];
            $table = $model->getTable();
            $columns = Schema::getColumnListing($table);

            foreach ($definition['fields'] as $field => $config) {
                if (in_array($config['type'], ['belongsToMany', 'roles'], true)) {
                    continue;
                }

                $this->assertContains($field, $columns, "Field [{$key}.{$field}] is not a column on [{$table}].");
            }

            foreach (['columns', 'search', 'sort'] as $group) {
                foreach ($definition[$group] as $column) {
                    $this->assertContains($column, $columns, "[{$key}] {$group} column [{$column}] is missing on [{$table}].");
                }
            }
        }
    }

    public function test_resource_relations_exist_on_their_models(): void
    {
        foreach (config('admin_resources.resources') as $key => $definition) {
            $model = new $definition['model'];

            foreach ($definition['fields'] as $field => $config) {
                $type = $config['type'];

                if ($type === 'roles') {
                    $this->assertTrue(method_exists($model, 'roles'), "[{$key}] is missing the [roles] relation.");

                    continue;
                }

                if (! in_array($type, ['belongsTo', 'belongsToMany'], true)) {
                    continue;
                }

                $relation = $config['relation']
                    ?? (str_ends_with($field, '_id') ? Str::camel(substr($field, 0, -3)) : Str::camel($field));

                $this->assertTrue(
                    method_exists($model, $relation),
                    "[{$key}.{$field}] points at a missing [{$relation}] relation."
                );
            }

            foreach ($definition['with'] ?? [] as $eager) {
                $relation = explode(':', $eager)[0];
                $this->assertTrue(
                    method_exists($model, $relation),
                    "[{$key}] eager loads a missing [{$relation}] relation."
                );
            }
        }
    }

    public function test_every_registered_resource_index_responds_for_super_admin(): void
    {
        $admin = $this->admin();

        foreach (array_keys(config('admin_resources.resources')) as $resource) {
            $this->actingAs($admin)
                ->getJson(route('admin.resources.index', ['resource' => $resource]))
                ->assertOk();
        }
    }

    public function test_resource_defaults_the_current_user_for_creator_fields(): void
    {
        $admin = $this->admin();
        $supplier = Supplier::create(['name' => 'Acme Supplies']);
        $warehouse = Warehouse::factory()->create();

        $this->actingAs($admin)->postJson(
            route('admin.resources.store', ['resource' => 'purchase_orders']),
            [
                'po_number' => 'PO-TEST-0001',
                'supplier_id' => $supplier->id,
                'warehouse_id' => $warehouse->id,
                'expected_date' => '2026-02-01',
                'approved_at' => '2026-01-15 09:30:00',
            ]
        )->assertCreated()
            ->assertJsonPath('row.values.expected_date', '2026-02-01')
            ->assertJsonPath('row.values.approved_at', '2026-01-15T09:30');

        $this->assertSame($admin->id, PurchaseOrder::firstOrFail()->created_by);
    }

    public function test_resource_index_searches_and_sorts_records(): void
    {
        $admin = $this->admin();
        Author::factory()->create(['name' => 'Alpha Writer', 'slug' => 'alpha-writer']);
        Author::factory()->create(['name' => 'Beta Writer', 'slug' => 'beta-writer']);
        Author::factory()->create(['name' => 'Gamma Writer', 'slug' => 'gamma-writer']);

        $this->actingAs($admin)->getJson(
            route('admin.resources.index', ['resource' => 'authors', 'q' => 'Beta', 'sort' => 'name', 'dir' => 'asc'])
        )->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('rows.0.values.name', 'Beta Writer');

        $this->actingAs($admin)->getJson(
            route('admin.resources.index', ['resource' => 'authors', 'sort' => 'name', 'dir' => 'desc'])
        )->assertOk()
            ->assertJsonPath('rows.0.values.name', 'Gamma Writer');
    }
}
