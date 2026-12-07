<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Catalogue\UpsertBookAction;
use App\Enums\BookAvailability;
use App\Enums\BookStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Http\Resources\Admin\CatalogueBookResource;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CatalogueController extends Controller
{
    /** @var list<int> Allowed page sizes in the catalogue table. */
    private const PER_PAGE = [12, 24, 48];

    /** @var list<string> Allow-listed sort keys mapped to real columns. */
    private const SORTS = ['title', 'sku', 'price', 'stock', 'status', 'updated'];

    /** @var int Maximum number of rows returned by an export request. */
    private const EXPORT_LIMIT = 5000;

    /** Correlated subquery that resolves a book's total on-hand stock. */
    private const STOCK_SQL = '(select coalesce(sum(inventories.on_hand), 0) from inventories where inventories.book_id = books.id)';

    public function __construct(private readonly UpsertBookAction $upsertBook) {}

    /**
     * Return the filtered catalogue as JSON for the admin SPA.
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Book::class);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', Rule::in(array_merge(['all'], BookStatus::values()))],
            'stock' => ['nullable', 'string', Rule::in(['all', 'in_stock', 'low', 'out'])],
            'sort' => ['nullable', 'string', Rule::in(self::SORTS)],
            'dir' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            'per' => ['nullable', 'integer', Rule::in(self::PER_PAGE)],
            'export' => ['nullable', 'boolean'],
        ]);

        $query = $this->buildQuery($validated);
        $export = (bool) ($validated['export'] ?? false);

        if ($export) {
            $list = $query->limit(self::EXPORT_LIMIT)->get();
            $rows = CatalogueBookResource::collection($list)->resolve($request);
            $meta = ['total' => count($rows), 'page' => 1, 'per' => count($rows), 'lastPage' => 1];
        } else {
            $page = $query->paginate((int) ($validated['per'] ?? 12));
            $rows = CatalogueBookResource::collection($page->getCollection())->resolve($request);
            $meta = [
                'total' => $page->total(),
                'page' => $page->currentPage(),
                'per' => $page->perPage(),
                'lastPage' => $page->lastPage(),
            ];
        }

        $user = $request->user();

        return response()->json([
            'filters' => [
                'q' => $validated['q'] ?? '',
                'category' => $validated['category'] ?? 'all',
                'status' => $validated['status'] ?? 'all',
                'stock' => $validated['stock'] ?? 'all',
                'sort' => $validated['sort'] ?? 'updated',
                'dir' => $validated['dir'] ?? 'desc',
                'per' => (int) ($validated['per'] ?? 12),
            ],
            'summary' => $this->summary(),
            'options' => $this->options(),
            'can' => [
                'create' => (bool) $user?->can('create', Book::class),
                'update' => (bool) $user?->can('catalogue.update'),
                'delete' => (bool) $user?->can('catalogue.delete'),
            ],
            'rows' => $rows,
            'meta' => $meta,
            'generatedAt' => now()->toIso8601String(),
        ]);
    }

    /**
     * Persist a new publication.
     */
    public function store(BookRequest $request): JsonResponse
    {
        $book = $this->upsertBook->handle(null, $request->validated());

        return response()->json([
            'message' => 'created',
            'book' => (new CatalogueBookResource($book))->resolve($request),
        ], 201);
    }

    /**
     * Update an existing publication.
     */
    public function update(BookRequest $request, Book $book): JsonResponse
    {
        $updated = $this->upsertBook->handle($book, $request->validated());

        return response()->json([
            'message' => 'updated',
            'book' => (new CatalogueBookResource($updated))->resolve($request),
        ]);
    }

    /**
     * Soft-delete a publication.
     */
    public function destroy(Book $book): JsonResponse
    {
        Gate::authorize('delete', $book);
        $book->delete();

        return response()->json(['message' => 'deleted']);
    }

    /**
     * Apply the search, filter and sort clauses from the validated request.
     *
     * @param  array<string, mixed>  $filters
     * @return Builder<Book>
     */
    private function buildQuery(array $filters): Builder
    {
        $query = Book::query()
            ->with(['authors:id,name', 'categories:id,name', 'publisher:id,name', 'images:id,book_id,path,is_primary,sort_order'])
            ->withSum('inventories', 'on_hand');

        if ($term = trim((string) ($filters['q'] ?? ''))) {
            $query->where(function ($where) use ($term): void {
                $where->where('title', 'like', "%{$term}%")
                    ->orWhere('subtitle', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('isbn', 'like', "%{$term}%");
            });
        }

        if (($category = $filters['category'] ?? 'all') && $category !== 'all') {
            $query->whereHas('categories', fn ($c) => $c->where('slug', $category));
        }

        if (($status = $filters['status'] ?? 'all') && $status !== 'all') {
            $query->where('status', $status);
        }

        match ($filters['stock'] ?? 'all') {
            'in_stock' => $query->whereRaw(self::STOCK_SQL.' > 0'),
            'low' => $query->whereRaw(self::STOCK_SQL.' > 0 and '.self::STOCK_SQL.' <= books.min_stock'),
            'out' => $query->whereRaw(self::STOCK_SQL.' <= 0'),
            default => null,
        };

        $dir = ($filters['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $column = match ($filters['sort'] ?? 'updated') {
            'title' => 'books.title',
            'sku' => 'books.sku',
            'price' => 'books.price',
            'status' => 'books.status',
            default => 'books.updated_at',
        };

        if (($filters['sort'] ?? 'updated') === 'stock') {
            $query->orderByRaw(self::STOCK_SQL.' '.$dir);
        } else {
            $query->orderBy($column, $dir);
        }

        return $query->orderByDesc('books.id');
    }

    /**
     * Aggregate figures for the catalogue KPI cards.
     *
     * @return array{total: int, published: int, low: int, out: int, units: int}
     */
    private function summary(): array
    {
        return [
            'total' => Book::query()->count(),
            'published' => Book::query()->where('status', BookStatus::Published->value)->count(),
            'low' => Book::query()->whereRaw(self::STOCK_SQL.' > 0 and '.self::STOCK_SQL.' <= books.min_stock')->count(),
            'out' => Book::query()->whereRaw(self::STOCK_SQL.' <= 0')->count(),
            'units' => (int) Inventory::query()->sum('on_hand'),
        ];
    }

    /**
     * Select options powering the catalogue filters and the publication form.
     *
     * @return array{categories: array<int, array<string, mixed>>, authors: array<int, array<string, mixed>>, publishers: array<int, array<string, mixed>>, statuses: list<string>, availabilities: list<string>}
     */
    private function options(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name', 'slug'])
                ->map(fn (Category $c): array => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])->all(),
            'authors' => Author::query()->orderBy('name')->get(['id', 'name'])
                ->map(fn (Author $a): array => ['id' => $a->id, 'name' => $a->name])->all(),
            'publishers' => Publisher::query()->orderBy('name')->get(['id', 'name'])
                ->map(fn (Publisher $p): array => ['id' => $p->id, 'name' => $p->name])->all(),
            'statuses' => BookStatus::values(),
            'availabilities' => BookAvailability::values(),
        ];
    }
}
