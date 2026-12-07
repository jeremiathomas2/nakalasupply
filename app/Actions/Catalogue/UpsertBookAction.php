<?php

namespace App\Actions\Catalogue;

use App\Enums\BookStatus;
use App\Models\Book;
use App\Models\BookImage;
use App\Models\Warehouse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpsertBookAction
{
    /**
     * Create or update a publication, its relations, cover images, and primary stock inside a transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(?Book $book, array $data): Book
    {
        $creating = $book === null;
        $target = $book ?? new Book;
        $storedUploads = [];
        $filesToDeleteAfterCommit = [];

        try {
            $saved = DB::transaction(function () use ($target, $data, $creating, &$storedUploads, &$filesToDeleteAfterCommit): Book {
                $this->fillBook($target, $data, $creating);
                $target->save();

                $this->syncRelations($target, $data);
                $this->syncImages($target, $data, $storedUploads, $filesToDeleteAfterCommit);

                if ($creating || array_key_exists('stock', $data)) {
                    $this->applyStock($target, $data['stock'] ?? null);
                }

                return $target->refresh()->load([
                    'authors:id,name',
                    'categories:id,name',
                    'publisher:id,name',
                    'images',
                ])->loadSum('inventories', 'on_hand');
            });
        } catch (\Throwable $exception) {
            foreach ($storedUploads as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        foreach ($filesToDeleteAfterCommit as $oldPath) {
            $this->deleteStoredFile($oldPath);
        }

        return $saved;
    }

    /**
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

        if ($book->status === BookStatus::Published->value && ! $book->published_at) {
            $book->published_at = now();
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncRelations(Book $book, array $data): void
    {
        $book->authors()->sync(array_filter([$data['author_id'] ?? null]));
        $book->categories()->sync(array_filter([$data['category_id'] ?? null]));
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>  $storedUploads
     * @param  list<string>  $filesToDeleteAfterCommit
     */
    private function syncImages(Book $book, array $data, array &$storedUploads, array &$filesToDeleteAfterCommit): void
    {
        $this->storeImage($book, 'front', true, 0, $data, $storedUploads, $filesToDeleteAfterCommit);
        $this->storeImage($book, 'back', false, 1, $data, $storedUploads, $filesToDeleteAfterCommit);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>  $storedUploads
     * @param  list<string>  $filesToDeleteAfterCommit
     */
    private function storeImage(
        Book $book,
        string $position,
        bool $primary,
        int $order,
        array $data,
        array &$storedUploads,
        array &$filesToDeleteAfterCommit
    ): void {
        $existing = $book->images()->where('is_primary', $primary)->first();
        $file = $data[$position.'_image_file'] ?? null;
        $url = trim((string) ($data[$position.'_image_url'] ?? ''));

        if ($file instanceof UploadedFile) {
            $path = $file->store('books', 'public');
            $storedUploads[] = $path;
        } elseif ($url !== '') {
            if ($existing && Book::resolveImageUrl($existing->path) === $url) {
                return;
            }

            $path = $url;
        } else {
            if ($existing) {
                $filesToDeleteAfterCommit[] = $existing->path;
                $existing->delete();
            }

            return;
        }

        if ($existing && $existing->path !== $path) {
            $filesToDeleteAfterCommit[] = $existing->path;
        }

        $payload = [
            'path' => $path,
            'is_primary' => $primary,
            'sort_order' => $order,
            'alt_text' => $book->title,
        ];

        if ($existing instanceof BookImage) {
            $existing->update($payload);
        } else {
            $book->images()->create($payload);
        }
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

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
