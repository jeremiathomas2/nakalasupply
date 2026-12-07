<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\BookAvailability;
use App\Http\Controllers\Controller;
use App\Http\Requests\CartAddRequest;
use App\Http\Requests\CartUpdateRequest;
use App\Models\Book;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $carts) {}

    public function index(Request $request): View
    {
        $cart = $this->carts->resolveOrCreate($request)->load('items.book.authors', 'items.book.images');
        $subtotal = $cart->items->sum(fn (CartItem $item): float => $item->quantity * (float) $item->unit_price);

        return view('storefront.cart.index', compact('cart', 'subtotal'));
    }

    public function summary(Request $request): JsonResponse
    {
        $cart = $this->carts->findExisting($request);

        return response()->json($this->carts->summary($cart));
    }

    public function add(CartAddRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $book = Book::query()->published()->findOrFail($data['book_id']);

        if ($book->availability === BookAvailability::OutOfStock->value) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This publication is currently out of stock.'], 422);
            }

            return back()->withErrors('This publication is currently out of stock.');
        }

        $cart = $this->carts->resolveOrCreate($request);
        $qty = (int) ($data['quantity'] ?? 1);
        $item = $cart->items()->where('book_id', $book->id)->first();
        $price = $book->effective_price;

        if ($item) {
            $item->update(['quantity' => min(20, $item->quantity + $qty), 'unit_price' => $price]);
        } else {
            $cart->items()->create(['book_id' => $book->id, 'quantity' => $qty, 'unit_price' => $price]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Book added to cart.',
                'cart' => $this->carts->summary($cart->refresh()),
            ]);
        }

        return back()->with('success', 'Book added to cart.');
    }

    public function update(CartUpdateRequest $request, CartItem $item): RedirectResponse|JsonResponse
    {
        $cart = $this->carts->resolveOrCreate($request);
        abort_unless($item->cart_id === $cart->id, 403);

        $item->update(['quantity' => $request->validated()['quantity']]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Cart updated.',
                'cart' => $this->carts->summary($cart->refresh()),
            ]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, CartItem $item): RedirectResponse|JsonResponse
    {
        $cart = $this->carts->resolveOrCreate($request);
        abort_unless($item->cart_id === $cart->id, 403);

        $item->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item removed.',
                'cart' => $this->carts->summary($cart->refresh()),
            ]);
        }

        return back()->with('success', 'Item removed.');
    }
}
