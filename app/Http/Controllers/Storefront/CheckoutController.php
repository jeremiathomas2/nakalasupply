<?php

namespace App\Http\Controllers\Storefront;

use App\Actions\Orders\PlaceOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $carts,
        private readonly PlaceOrderAction $placeOrder,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->carts->findExisting($request);
        if (! $cart) {
            return redirect()->route('cart.index')->withErrors('Your cart is empty.');
        }

        $cart->load('items.book.authors', 'items.book.publisher');
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors('Your cart is empty.');
        }

        $subtotal = $cart->items->sum(fn (CartItem $item): float => $item->quantity * (float) $item->unit_price);
        $delivery = $subtotal >= PlaceOrderAction::FREE_DELIVERY_THRESHOLD ? 0.0 : PlaceOrderAction::STANDARD_DELIVERY_FEE;
        $total = $subtotal + $delivery;

        return view('storefront.checkout.index', compact('cart', 'subtotal', 'delivery', 'total'));
    }

    public function place(CheckoutRequest $request): RedirectResponse
    {
        $cart = $this->carts->findExisting($request);
        if (! $cart) {
            return redirect()->route('cart.index')->withErrors('Your cart is empty.');
        }

        $order = $this->placeOrder->handle(
            cart: $cart,
            data: $request->validated(),
            actor: $request->user(),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );

        $url = URL::temporarySignedRoute('checkout.confirmation', now()->addDays(7), ['order' => $order->id]);

        return redirect()->to($url)->with('success', 'Order placed successfully.');
    }

    public function confirmation(Request $request, Order $order): View
    {
        $isOwner = $request->user() !== null && $request->user()->can('view', $order);
        abort_unless($isOwner || $request->hasValidSignature(), 403);

        $order->load('items', 'payments');

        return view('storefront.checkout.confirmation', compact('order'));
    }
}
