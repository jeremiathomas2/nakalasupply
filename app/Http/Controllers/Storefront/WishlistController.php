<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Toggle a published book in the user's or guest's wishlist.
     */
    public function toggle(Request $request): JsonResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
        ]);

        $book = Book::query()->published()->findOrFail($data['book_id']);
        $saved = false;

        if ($user = $request->user()) {
            $existing = Wishlist::query()
                ->where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->first();

            if ($existing) {
                $existing->delete();
            } else {
                Wishlist::query()->create(['user_id' => $user->id, 'book_id' => $book->id]);
                $saved = true;
            }

            $wishIds = Wishlist::query()->where('user_id', $user->id)->pluck('book_id')->all();
        } else {
            $wishIds = array_values(array_map('intval', (array) $request->session()->get('wishlist', [])));

            if (in_array($book->id, $wishIds, true)) {
                $wishIds = array_values(array_filter($wishIds, static fn (int $id): bool => $id !== $book->id));
            } else {
                $wishIds[] = $book->id;
                $saved = true;
            }

            $request->session()->put('wishlist', $wishIds);
        }

        $items = $wishIds === []
            ? []
            : Book::query()
                ->published()
                ->whereIn('id', $wishIds)
                ->with(['authors', 'images'])
                ->withReviewAggregates()
                ->get()
                ->map(fn (Book $entry): array => $entry->toStorefrontArray())
                ->values()
                ->all();

        return response()->json([
            'saved' => $saved,
            'items' => $items,
        ]);
    }
}
