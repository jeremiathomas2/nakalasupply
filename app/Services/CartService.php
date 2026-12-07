<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartService
{
    /**
     * Resolve or create the active cart for the authenticated user or guest session,
     * merging any guest session cart when a user signs in.
     */
    public function resolveOrCreate(Request $request): Cart
    {
        if ($user = $request->user()) {
            $cart = Cart::query()->firstOrCreate(['user_id' => $user->id], ['currency' => 'TZS']);
            $sessionCart = $this->findGuestCart($request);

            if ($sessionCart && $sessionCart->id !== $cart->id) {
                $sessionCart->loadMissing('items');
                foreach ($sessionCart->items as $item) {
                    $existing = $cart->items()->where('book_id', $item->book_id)->first();
                    if ($existing) {
                        $existing->update(['quantity' => min(20, $existing->quantity + $item->quantity)]);
                    } else {
                        $cart->items()->create($item->only(['book_id', 'quantity', 'unit_price']));
                    }
                }
                $sessionCart->items()->delete();
                $sessionCart->delete();
            }

            $request->session()->forget('cart_id');

            return $cart;
        }

        $cart = $this->findGuestCart($request);

        if (! $cart) {
            $cart = Cart::query()->create([
                'session_id' => $request->session()->getId(),
                'currency' => 'TZS',
            ]);
        }

        $request->session()->put('cart_id', $cart->id);

        return $cart;
    }

    /**
     * Resolve an existing cart without creating a new database row.
     */
    public function findExisting(Request $request): ?Cart
    {
        if ($user = $request->user()) {
            return Cart::query()->where('user_id', $user->id)->first();
        }

        return $this->findGuestCart($request);
    }

    /**
     * Serialize the cart into a lightweight payload for the storefront drawer.
     *
     * @return array{count: int, subtotal: float, items: array<int, array<string, mixed>>}
     */
    public function summary(?Cart $cart): array
    {
        if (! $cart) {
            return ['count' => 0, 'subtotal' => 0.0, 'items' => []];
        }

        $cart->loadMissing(['items.book.authors', 'items.book.images']);

        $items = $cart->items->map(function (CartItem $item): ?array {
            $book = $item->book;
            if (! $book) {
                return null;
            }

            $bookData = $book->toStorefrontArray();

            return [
                'id' => $item->id,
                'bookId' => $book->id,
                'slug' => $book->slug,
                'url' => $bookData['url'],
                'title' => $book->title,
                'author' => $bookData['author'],
                'unitPrice' => (float) $item->unit_price,
                'quantity' => (int) $item->quantity,
                'lineTotal' => round($item->quantity * (float) $item->unit_price, 2),
                'coverUrl' => $bookData['coverUrl'],
                'cover' => $bookData['cover'],
            ];
        })->filter()->values()->all();

        $count = (int) collect($items)->sum('quantity');
        $subtotal = (float) collect($items)->sum('lineTotal');

        return [
            'count' => $count,
            'subtotal' => round($subtotal, 2),
            'items' => $items,
        ];
    }

    private function findGuestCart(Request $request): ?Cart
    {
        $cartId = $request->session()->get('cart_id');

        if ($cartId) {
            $byId = Cart::query()->whereNull('user_id')->find($cartId);
            if ($byId) {
                return $byId;
            }
        }

        return Cart::query()
            ->whereNull('user_id')
            ->where('session_id', $request->session()->getId())
            ->first();
    }
}
