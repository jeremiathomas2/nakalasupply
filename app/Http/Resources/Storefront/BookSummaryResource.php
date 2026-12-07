<?php

namespace App\Http\Resources\Storefront;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Book
 */
class BookSummaryResource extends JsonResource
{
    /**
     * Transform the book into the storefront card/search JSON payload.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->toStorefrontArray();
    }
}
