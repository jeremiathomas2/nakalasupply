<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    private function cart(Request $request): Cart
    {
        if ($user = $request->user()) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id], ['currency' => 'TZS']);
            $sessionCartId = $request->session()->get('cart_id');
            $sessionCart = Cart::query()
                ->whereNull('user_id')
                ->where(function ($q) use ($request, $sessionCartId) {
                    $q->where('session_id', $request->session()->getId());
                    if ($sessionCartId) {
                        $q->orWhere('id', $sessionCartId);
                    }
                })
                ->first();
            if ($sessionCart && $sessionCart->id !== $cart->id) {
                foreach ($sessionCart->items as $item) {
                    $existing = $cart->items()->where('book_id', $item->book_id)->first();
                    if ($existing) {
                        $existing->increment('quantity', $item->quantity);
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

        $cartId = $request->session()->get('cart_id');
        $cart = null;
        if ($cartId) {
            $cart = Cart::whereNull('user_id')->find($cartId);
        }
        if (! $cart) {
            $cart = Cart::whereNull('user_id')->where('session_id', $request->session()->getId())->first();
        }
        if (! $cart) {
            $cart = Cart::create(['session_id' => $request->session()->getId(), 'currency' => 'TZS']);
        }
        $request->session()->put('cart_id', $cart->id);

        return $cart;
    }

    public function index(Request $request): View
    {
        $cart = $this->cart($request)->load('items.book.authors', 'items.book.images');
        $subtotal = $cart->items->sum(fn ($i) => $i->quantity * (float) $i->unit_price);

        return view('storefront.cart.index', compact('cart', 'subtotal'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);
        $book = Book::published()->findOrFail($data['book_id']);
        $cart = $this->cart($request);
        $qty = (int) ($data['quantity'] ?? 1);
        $item = $cart->items()->where('book_id', $book->id)->first();
        $price = $book->sale_price ?? $book->price;
        if ($item) {
            $item->update(['quantity' => min(20, $item->quantity + $qty), 'unit_price' => $price]);
        } else {
            $cart->items()->create(['book_id' => $book->id, 'quantity' => $qty, 'unit_price' => $price]);
        }

        return back()->with('success', 'Book added to cart.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $cart = $this->cart($request);
        abort_unless($item->cart_id === $cart->id, 403);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:20']]);
        $item->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, CartItem $item): RedirectResponse
    {
        $cart = $this->cart($request);
        abort_unless($item->cart_id === $cart->id, 403);
        $item->delete();

        return back()->with('success', 'Item removed.');
    }
}
