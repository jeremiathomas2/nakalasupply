<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = ['book_id', 'warehouse_id', 'storage_location_id', 'on_hand', 'reserved', 'damaged', 'quarantined', 'incoming'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function storageLocation(): BelongsTo
    {
        return $this->belongsTo(StorageLocation::class);
    }

    public function getAvailableAttribute(): int
    {
        return max(0, $this->on_hand - $this->reserved - $this->quarantined);
    }
}
