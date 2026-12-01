<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = ['book_id', 'warehouse_id', 'type', 'quantity', 'before_on_hand', 'after_on_hand', 'reference_type', 'reference_id', 'reason', 'user_id', 'meta'];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
