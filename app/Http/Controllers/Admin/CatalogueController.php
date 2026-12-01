<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookImage;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Publisher;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CatalogueController extends Controller
{
    /**
     * Statuses a publication can be saved with, mirroring the books table enum.
     *
     * @var list<string>
     */
    public const STATUSES = ['draft', 'review', 'approved', 'published', 'scheduled', 'unpublished', 'archived'];

    /**
     * Availability values, mirroring the books table enum.
     *
     * @var list<string>
     */
    public const AVAILABILITIES = ['in_stock', 'low_stock', 'out_of_stock', 'pre_order', 'coming_soon', 'discontinued'];

    /** @var list<int> Allowed page sizes in the catalogue table. */
    private const PER_PAGE = [12, 24, 48];

    /** @var list<string> Allow-listed sort keys mapped to real columns. */
    private const SORTS = ['title', 'sku', 'price', 'stock', 'status', 'updated'];

    /** @var int Maximum number of rows returned by an export request. */
    private const EXPORT_LIMIT = 5000;

    /** Correlated subquery that resolves a book's total on-hand stock. */
    private const STOCK_SQL = '(select coalesce(sum(inventories.on_hand), 0) from inventories where inventories.book_id = books.id)';

    /**
     * Return the filtered catalogue as JSON for the admin SPA.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', Rule::in(array_merge(['all'], self::STATUSES))],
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
            $rows = $list->map(fn (Book $book): array => $this->bookRow($book))->values()->all();
            $meta = ['total' => count($rows), 'page' => 1, 'per' => count($rows), 'lastPage' => 1];
        } else {
            $page = $query->paginate((int) ($validated['per'] ?? 12));
            $rows = $page->getCollection()->map(fn (Book $book): array => $this->bookRow($book))->values()->all();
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
                'create' => (bool) $user?->can('catalogue.create'),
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
        $data = $request->validated();

        $book = new Book;
        $this->fillBook($book, $data, true);
        $book->save();

        $this->syncRelations($book, $data);
        $this->syncImages($book, $data);
        $this->applyStock($book, $data['stock'] ?? null);

        return response()->json(['message' => 'created', 'book' => $this->bookRow($book->refresh())], 201);
    }

    /**
     * Update an existing publication.
     */
    public function update(BookRequest $request, Book $book): JsonResponse
    {
        $data = $request->validated();

        $this->fillBook($book, $data, false);
        $book->save();

        $this->syncRelations($book, $data);
        $this->syncImages($book, $data);

        if (array_key_exists('stock', $data)) {
            $this->applyStock($book, $data['stock']);
        }

        return response()->json(['message' => 'updated', 'book' => $this->bookRow($book->refresh())]);
    }

    /**
     * Soft-delete a publication.
     */
    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json(['message' => 'deleted']);
    }

    /**
     * Apply the search, filter and sort clauses from the validated request.
     *
     * @param  array<string, mixed>  $filters
     * @return Builder<Book>
     */
    private function buildQuery(array $filters)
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
            'total' => Book::count(),
            'published' => Book::where('status', 'published')->count(),
            'low' => Book::whereRaw(self::STOCK_SQL.' > 0 and '.self::STOCK_SQL.' <= books.min_stock')->count(),
            'out' => Book::whereRaw(self::STOCK_SQL.' <= 0')->count(),
            'units' => (int) Inventory::sum('on_hand'),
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
            'statuses' => self::STATUSES,
            'availabilities' => self::AVAILABILITIES,
        ];
    }

    /**
     * Shape a book (with its relations) into the array consumed by the SPA.
     *
     * @return array<string, mixed>
     */
    private function bookRow(Book $book): array
    {
        $book->loadMissing(['authors:id,name', 'categories:id,name', 'publisher:id,name', 'images']);

        $stock = $book->inventories_sum_on_hand;
        if ($stock === null) {
            $stock = $book->inventories()->sum('on_hand');
        }

        $author = $book->authors->first();
        $category = $book->categories->first();
        $front = $book->images->firstWhere('is_primary', true);
        $back = $book->images->firstWhere('is_primary', false);

        return [
            'id' => $book->id,
            'title' => $book->title,
            'subtitle' => $book->subtitle,
            'sku' => $book->sku,
            'isbn' => $book->isbn,
            'author' => $book->authors->pluck('name')->join(', '),
            'authorId' => $author?->id,
            'category' => $category?->name,
            'categoryId' => $category?->id,
            'publisher' => $book->publisher?->name,
            'publisherId' => $book->publisher_id,
            'price' => (float) $book->price,
            'salePrice' => $book->sale_price !== null ? (float) $book->sale_price : null,
            'effective' => (float) $book->effective_price,
            'cost' => (float) $book->cost_price,
            'status' => $book->status,
            'availability' => $book->availability,
            'stock' => (int) $stock,
            'minStock' => (int) $book->min_stock,
            'featured' => (bool) $book->is_featured,
            'bestseller' => (bool) $book->is_bestseller,
            'newArrival' => (bool) $book->is_new_arrival,
            'language' => $book->language,
            'description' => $book->description,
            'frontImage' => $this->imageUrl($front?->path),
            'backImage' => $this->imageUrl($back?->path),
            'updatedAt' => $book->updated_at?->toIso8601String(),
        ];
    }

    /**
     * Copy validated input onto the model, generating a slug only on create.
     *
     * @param  array<string, mixed>  $data
     */
    private function fillBook(Book $book, array $data, bool $creating): void
    {
        $book->fill([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'sku' => $data['sku'],
            'isbn' => $data['isbn'] ?? null,
            'publisher_id' => $data['publisher_id'] ?? null,
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'cost_price' => $data['cost_price'] ?? 0,
            'status' => $data['status'],
            'availability' => $data['availability'],
            'language' => $data['language'] ?? 'English',
            'description' => $data['description'] ?? null,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'is_bestseller' => (bool) ($data['is_bestseller'] ?? false),
            'is_new_arrival' => (bool) ($data['is_new_arrival'] ?? false),
        ]);

        if ($creating) {
            $book->slug = $this->uniqueSlug($data['title']);
            $book->currency = 'TZS';
        }

        if ($book->status === 'published' && ! $book->published_at) {
            $book->published_at = now();
        }
    }

    /**
     * Sync the book's author and category pivots from a single selected id.
     *
     * @param  array<string, mixed>  $data
     */
    private function syncRelations(Book $book, array $data): void
    {
        $book->authors()->sync(array_filter([$data['author_id'] ?? null]));
        $book->categories()->sync(array_filter([$data['category_id'] ?? null]));
    }

    /**
     * Persist the front (primary) and back cover images from a URL or upload.
     *
     * @param  array<string, mixed>  $data
     */
    private function syncImages(Book $book, array $data): void
    {
        $this->storeImage($book, 'front', true, 0, $data);
        $this->storeImage($book, 'back', false, 1, $data);
    }

    /**
     * Resolve a single cover slot, storing either an upload, a link or nothing.
     *
     * @param  array<string, mixed>  $data
     */
    private function storeImage(Book $book, string $position, bool $primary, int $order, array $data): void
    {
        $existing = $book->images()->where('is_primary', $primary)->first();
        $file = $data[$position.'_image_file'] ?? null;
        $url = trim((string) ($data[$position.'_image_url'] ?? ''));

        if ($file instanceof UploadedFile) {
            $path = $file->store('books', 'public');
        } elseif ($url !== '') {
            // The form echoes back the resolved URL for an untouched image.
            if ($existing && $this->imageUrl($existing->path) === $url) {
                return;
            }

            $path = $url;
        } else {
            $this->removeImage($existing);

            return;
        }

        if ($existing && $existing->path !== $path) {
            $this->deleteStoredFile($existing->path);
        }

        $payload = ['path' => $path, 'is_primary' => $primary, 'sort_order' => $order, 'alt_text' => $book->title];

        if ($existing) {
            $existing->update($payload);
        } else {
            $book->images()->create($payload);
        }
    }

    /**
     * Delete a stored cover and its backing file, if one exists.
     */
    private function removeImage(?BookImage $image): void
    {
        if (! $image) {
            return;
        }

        $this->deleteStoredFile($image->path);
        $image->delete();
    }

    /**
     * Resolve a stored image path to a browser-displayable URL.
     */
    private function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Remove an uploaded file from the public disk, leaving remote links alone.
     */
    private function deleteStoredFile(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Write the on-hand figure onto the primary warehouse inventory row.
     */
    private function applyStock(Book $book, ?int $stock): void
    {
        if ($stock === null) {
            return;
        }

        $warehouse = Warehouse::query()->orderBy('id')->first();

        if (! $warehouse) {
            return;
        }

        $book->inventories()->updateOrCreate(
            ['warehouse_id' => $warehouse->id],
            ['on_hand' => $stock],
        );
    }

    /**
     * Build a URL-safe slug that is unique across live and trashed books.
     */
    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'book';
        $slug = $base;
        $suffix = 1;

        while (Book::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$suffix);
        }

        return $slug;
    }
}
