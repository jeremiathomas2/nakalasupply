<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private function resolveCart(Request $request): Cart
    {
        if ($request->user()) {
            $cart = Cart::where('user_id', $request->user()->id)->first();
        } else {
            $cartId = $request->session()->get('cart_id');
            $cart = $cartId ? Cart::whereNull('user_id')->find($cartId) : null;
            if (! $cart) {
                $cart = Cart::whereNull('user_id')->where('session_id', $request->session()->getId())->first();
            }
        }
        if (! $cart) {
            abort(404);
        }
        $cart->load('items.book.authors', 'items.book.publisher');

        return $cart;
    }

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->resolveCart($request);
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors('Your cart is empty.');
        }
        $subtotal = $cart->items->sum(fn ($i) => $i->quantity * (float) $i->unit_price);
        $delivery = 5000;
        $total = $subtotal + $delivery;

        return view('storefront.checkout.index', compact('cart', 'subtotal', 'delivery', 'total'));
    }

    public function place(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'region' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'street' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:cod,mobile_money,bank_transfer,card'],
        ]);
        $cart = $this->resolveCart($request);
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors('Your cart is empty.');
        }

        $order = DB::transaction(function () use ($request, $data, $cart) {
            $subtotal = $cart->items->sum(fn ($i) => $i->quantity * (float) $i->unit_price);
            $delivery = 5000;
            $total = $subtotal + $delivery;
            $order = Order::create([
                'order_number' => 'NS-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $request->user()?->id,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'status' => $data['payment_method'] === 'cod' ? 'confirmed' : 'awaiting_payment',
                'payment_status' => 'pending',
                'payment_method' => $data['payment_method'],
                'currency' => 'TZS',
                'subtotal' => $subtotal,
                'discount_total' => 0,
                'tax_total' => 0,
                'delivery_total' => $delivery,
                'grand_total' => $total,
                'shipping_address' => ['region' => $data['region'], 'district' => $data['district'], 'street' => $data['street'] ?? null],
                'delivery_method' => 'standard',
                'placed_at' => now(),
            ]);
            foreach ($cart->items as $item) {
                $book = $item->book;
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'isbn' => $book->isbn,
                    'sku' => $book->sku,
                    'author_names' => $book->authors->pluck('name')->join(', '),
                    'publisher_name' => $book->publisher?->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'line_total' => $item->quantity * (float) $item->unit_price,
                ]);
            }
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => $order->status,
                'actor_id' => $request->user()?->id,
                'actor_type' => $request->user() ? 'user' : 'guest',
                'note' => 'Order placed',
            ]);
            Payment::create([
                'order_id' => $order->id,
                'user_id' => $request->user()?->id,
                'provider' => $data['payment_method'],
                'method' => $data['payment_method'],
                'amount' => $total,
                'currency' => 'TZS',
                'internal_reference' => 'PAY-'.strtoupper(Str::random(12)),
                'status' => 'pending',
            ]);
            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('checkout.confirmation', $order)->with('success', 'Order placed successfully.');
    }

    public function confirmation(Order $order): View
    {
        abort_unless(request()->user()?->id === $order->user_id || session()->has('success'), 403);
        $order->load('items', 'payments');

        return view('storefront.checkout.confirmation', compact('order'));
    }
}
