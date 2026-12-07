<?php

namespace App\Actions\Orders;

use App\Enums\BookAvailability;
use App\Enums\BookStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\OrderPlaced;
use App\Models\AuditLog;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\StockReservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrderAction
{
    public const FREE_DELIVERY_THRESHOLD = 100000.0;

    public const STANDARD_DELIVERY_FEE = 5000.0;

    /**
     * Place an order atomically from a resolved cart, re-validating prices,
     * applying optional coupons, reserving tracked inventory, and emitting OrderPlaced.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(Cart $cart, array $data, ?User $actor = null, ?string $ipAddress = null, ?string $userAgent = null): Order
    {
        $cart->loadMissing(['items.book.authors', 'items.book.publisher']);

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        $order = DB::transaction(function () use ($cart, $data, $actor, $ipAddress, $userAgent): Order {
            $subtotal = 0.0;
            $linePayloads = [];
            $reservations = [];

            foreach ($cart->items as $item) {
                $book = $item->book;

                if (! $book || $book->status !== BookStatus::Published->value || $book->availability === BookAvailability::OutOfStock->value) {
                    throw ValidationException::withMessages([
                        'cart' => sprintf('"%s" is no longer available for purchase.', $book?->title ?? 'Selected book'),
                    ]);
                }

                $inventories = Inventory::query()
                    ->where('book_id', $book->id)
                    ->orderBy('warehouse_id')
                    ->lockForUpdate()
                    ->get();

                if ($inventories->isNotEmpty()) {
                    $availableTotal = $inventories->sum(fn (Inventory $inv): int => $inv->available);
                    if ($availableTotal < $item->quantity) {
                        throw ValidationException::withMessages([
                            'cart' => sprintf('Insufficient stock for "%s" (%d available).', $book->title, $availableTotal),
                        ]);
                    }

                    $remaining = (int) $item->quantity;
                    foreach ($inventories as $inventory) {
                        if ($remaining <= 0) {
                            break;
                        }
                        $take = min($remaining, $inventory->available);
                        if ($take > 0) {
                            $inventory->increment('reserved', $take);
                            $reservations[] = [
                                'book_id' => $book->id,
                                'warehouse_id' => $inventory->warehouse_id,
                                'quantity' => $take,
                            ];
                            $remaining -= $take;
                        }
                    }
                }

                $unitPrice = (float) $book->effective_price;
                $lineTotal = round($unitPrice * $item->quantity, 2);
                $subtotal += $lineTotal;

                $linePayloads[] = [
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'isbn' => $book->isbn,
                    'sku' => $book->sku,
                    'author_names' => $book->authors->pluck('name')->join(', '),
                    'publisher_name' => $book->publisher?->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $unitPrice,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'line_total' => $lineTotal,
                ];
            }

            $delivery = $subtotal >= self::FREE_DELIVERY_THRESHOLD ? 0.0 : self::STANDARD_DELIVERY_FEE;
            $discount = 0.0;
            $couponCode = null;

            if (! empty($data['coupon_code'])) {
                $coupon = Coupon::query()
                    ->where('code', strtoupper(trim((string) $data['coupon_code'])))
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $coupon || ! $this->couponIsValid($coupon, $subtotal)) {
                    throw ValidationException::withMessages(['coupon_code' => 'Invalid or expired coupon code.']);
                }

                $couponCode = $coupon->code;
                [$discount, $delivery] = $this->applyCoupon($coupon, $subtotal, $delivery);
                $coupon->increment('used_count');
            }

            $total = max(0.0, round($subtotal - $discount + $delivery, 2));
            $initialStatus = $data['payment_method'] === 'cod'
                ? OrderStatus::Confirmed->value
                : OrderStatus::AwaitingPayment->value;

            $order = Order::query()->create([
                'order_number' => 'NS-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $actor?->id,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'status' => $initialStatus,
                'payment_status' => PaymentStatus::Pending->value,
                'payment_method' => $data['payment_method'],
                'currency' => 'TZS',
                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'tax_total' => 0,
                'delivery_total' => $delivery,
                'grand_total' => $total,
                'coupon_code' => $couponCode,
                'shipping_address' => [
                    'region' => $data['region'],
                    'district' => $data['district'],
                    'street' => $data['street'] ?? null,
                ],
                'delivery_method' => 'standard',
                'placed_at' => now(),
            ]);

            foreach ($linePayloads as $payload) {
                OrderItem::query()->create(['order_id' => $order->id, ...$payload]);
            }

            foreach ($reservations as $reservation) {
                StockReservation::query()->create([
                    'order_id' => $order->id,
                    'book_id' => $reservation['book_id'],
                    'warehouse_id' => $reservation['warehouse_id'],
                    'quantity' => $reservation['quantity'],
                    'status' => 'active',
                    'expires_at' => now()->addHours(24),
                ]);
            }

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => $order->status,
                'actor_id' => $actor?->id,
                'actor_type' => $actor ? 'user' : 'guest',
                'note' => 'Order placed',
            ]);

            Payment::query()->create([
                'order_id' => $order->id,
                'user_id' => $actor?->id,
                'provider' => $data['payment_method'],
                'method' => $data['payment_method'],
                'amount' => $total,
                'currency' => 'TZS',
                'internal_reference' => 'PAY-'.strtoupper(Str::random(12)),
                'status' => PaymentStatus::Pending->value,
            ]);

            AuditLog::query()->create([
                'actor_id' => $actor?->id,
                'action' => 'order.placed',
                'module' => 'checkout',
                'entity_type' => Order::class,
                'entity_id' => $order->id,
                'after_values' => ['order_number' => $order->order_number, 'grand_total' => $total],
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
            ]);

            $cart->items()->delete();

            return $order;
        });

        OrderPlaced::dispatch($order);

        return $order;
    }

    private function couponIsValid(Coupon $coupon, float $subtotal): bool
    {
        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return false;
        }
        if ($coupon->ends_at && $coupon->ends_at->isPast()) {
            return false;
        }
        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return false;
        }
        if ($coupon->min_order_amount !== null && $subtotal < (float) $coupon->min_order_amount) {
            return false;
        }

        return true;
    }

    /**
     * @return array{0: float, 1: float}
     */
    private function applyCoupon(Coupon $coupon, float $subtotal, float $delivery): array
    {
        if ($coupon->type === 'free_delivery') {
            return [0.0, 0.0];
        }

        $discount = $coupon->type === 'percentage'
            ? round($subtotal * ((float) $coupon->value / 100), 2)
            : (float) $coupon->value;

        if ($coupon->max_discount_amount !== null) {
            $discount = min($discount, (float) $coupon->max_discount_amount);
        }

        return [min($subtotal, max(0.0, $discount)), $delivery];
    }
}
