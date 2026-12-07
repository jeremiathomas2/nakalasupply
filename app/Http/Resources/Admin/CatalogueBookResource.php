<?php

namespace App\Http\Resources\Admin;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Book
 */
class CatalogueBookResource extends JsonResource
{
    /**
     * Transform the book into the admin catalogue table/form shape.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $stock = $this->inventories_sum_on_hand;
        if ($stock === null) {
            $stock = $this->relationLoaded('inventories')
                ? $this->inventories->sum('on_hand')
                : $this->inventories()->sum('on_hand');
        }

        $author = $this->authors->first();
        $category = $this->categories->first();
        $front = $this->images->firstWhere('is_primary', true);
        $back = $this->images->firstWhere('is_primary', false);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'sku' => $this->sku,
            'isbn' => $this->isbn,
            'author' => $this->authors->pluck('name')->join(', '),
            'authorId' => $author?->id,
            'category' => $category?->name,
            'categoryId' => $category?->id,
            'publisher' => $this->publisher?->name,
            'publisherId' => $this->publisher_id,
            'price' => (float) $this->price,
            'salePrice' => $this->sale_price !== null ? (float) $this->sale_price : null,
            'effective' => (float) $this->effective_price,
            'cost' => (float) $this->cost_price,
            'status' => $this->status,
            'availability' => $this->availability,
            'stock' => (int) $stock,
            'minStock' => (int) $this->min_stock,
            'featured' => (bool) $this->is_featured,
            'bestseller' => (bool) $this->is_bestseller,
            'newArrival' => (bool) $this->is_new_arrival,
            'language' => $this->language,
            'description' => $this->description,
            'frontImage' => Book::resolveImageUrl($front?->path),
            'backImage' => Book::resolveImageUrl($back?->path),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
