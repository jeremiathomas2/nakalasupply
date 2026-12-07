<?php

namespace App\Actions\Inventory;

use App\Models\AuditLog;
use App\Models\Book;
use App\Models\Inventory;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReceiveStockAction
{
    /**
     * Receive stock into a warehouse and log both StockMovement and AuditLog entries.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data, User $actor): Inventory
    {
        $book = $this->resolveBook($data);
        $warehouse = $this->resolveWarehouse($data['warehouse_code'] ?? null);
        $quantity = (int) $data['quantity'];

        return DB::transaction(function () use ($book, $warehouse, $quantity, $data, $actor): Inventory {
            $inventory = Inventory::query()
                ->where('book_id', $book->id)
                ->where('warehouse_id', $warehouse->id)
                ->lockForUpdate()
                ->first();

            if (! $inventory) {
                $inventory = Inventory::query()->create([
                    'book_id' => $book->id,
                    'warehouse_id' => $warehouse->id,
                    'on_hand' => 0,
                ]);
            }

            $before = (int) $inventory->on_hand;
            $after = $before + $quantity;
            $inventory->update(['on_hand' => $after]);

            StockMovement::query()->create([
                'book_id' => $book->id,
                'warehouse_id' => $warehouse->id,
                'type' => 'receipt',
                'quantity' => $quantity,
                'before_on_hand' => $before,
                'after_on_hand' => $after,
                'reference_type' => 'manual_receive',
                'reason' => $data['reason'] ?? 'Quick stock receipt',
                'user_id' => $actor->id,
            ]);

            AuditLog::query()->create([
                'actor_id' => $actor->id,
                'action' => 'inventory.received',
                'module' => 'inventory',
                'entity_type' => Inventory::class,
                'entity_id' => $inventory->id,
                'before_values' => ['on_hand' => $before],
                'after_values' => ['on_hand' => $after],
            ]);

            return $inventory->refresh()->load(['book:id,title,sku,min_stock', 'warehouse:id,code,name']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveBook(array $data): Book
    {
        if (! empty($data['book_id'])) {
            return Book::query()->findOrFail($data['book_id']);
        }

        $term = trim((string) ($data['query'] ?? ''));
        if ($term !== '') {
            $book = Book::query()
                ->where('sku', $term)
                ->orWhere('isbn', $term)
                ->orWhere('title', 'like', "%{$term}%")
                ->first();

            if ($book) {
                return $book;
            }
        }

        throw ValidationException::withMessages(['query' => 'Matching publication or SKU not found.']);
    }

    private function resolveWarehouse(?string $code): Warehouse
    {
        if ($code !== null && trim($code) !== '') {
            $warehouse = Warehouse::query()->where('code', trim($code))->first();
            if ($warehouse) {
                return $warehouse;
            }
        }

        $default = Warehouse::query()->orderBy('id')->first();
        if (! $default) {
            throw ValidationException::withMessages(['warehouse_code' => 'No warehouse configured.']);
        }

        return $default;
    }
}
