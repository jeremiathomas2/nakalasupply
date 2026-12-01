<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DashboardDemoSeeder extends Seeder
{
    /** @var array<int, array{0: string, 1: string}> Customer name and region pairs. */
    private const CUSTOMERS = [
        ['Amina Juma', 'Mwanza'],
        ['Baraka Mushi', 'Arusha'],
        ['Neema Kileo', 'Dar es Salaam'],
        ['Salim Hassan', 'Zanzibar'],
        ['Grace Mwakyusa', 'Mbeya'],
        ['Joseph Massawe', 'Dodoma'],
        ['Fatuma Ally', 'Tanga'],
        ['Peter Lyimo', 'Kilimanjaro'],
    ];

    /** @var array<string, int> Order status weights for the demo distribution. */
    private const STATUS_WEIGHTS = [
        'delivered' => 40,
        'completed' => 6,
        'in_transit' => 9,
        'out_for_delivery' => 5,
        'dispatched' => 5,
        'packed' => 6,
        'ready_for_dispatch' => 3,
        'processing' => 8,
        'confirmed' => 5,
        'awaiting_payment' => 7,
        'pending_payment' => 3,
        'cancelled' => 4,
        'delivery_failed' => 2,
    ];

    public function run(): void
    {
        if (Order::query()->exists()) {
            return;
        }

        $warehouse = Warehouse::query()->firstOrCreate(
            ['code' => 'WH-MAIN'],
            ['name' => 'Main Warehouse', 'type' => 'main', 'is_active' => true]
        );

        $books = Book::query()->where('status', 'published')->get();
        if ($books->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($warehouse, $books): void {
            $customers = $this->seedCustomers();
            $this->seedInventory($warehouse, $books);
            $this->seedOrders($customers, $books);
        });
    }

    /**
     * @return array<int, array{model: User, region: string}>
     */
    private function seedCustomers(): array
    {
        return collect(self::CUSTOMERS)->map(function (array $pair, int $i): array {
            [$name, $region] = $pair;
            $email = Str::slug($name).'@nakala.test';

            $user = User::query()->firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'phone' => '+2557'.str_pad((string) random_int(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                    'status' => 'active',
                    'email_verified_at' => now()->subDays(random_int(30, 120)),
                    'created_at' => now()->subDays(90 - $i * 9),
                ]
            );

            if (! $user->hasRole('Customer')) {
                $user->assignRole('Customer');
            }

            return ['model' => $user, 'region' => $region];
        })->all();
    }

    /**
     * @param  Collection<int, Book>  $books
     */
    private function seedInventory(Warehouse $warehouse, $books): void
    {
        $onHand = [7, 3, 14, 9, 120, 64, 22, 45];

        foreach ($books as $i => $book) {
            $book->forceFill(['min_stock' => 20])->save();

            Inventory::query()->updateOrCreate(
                ['book_id' => $book->id, 'warehouse_id' => $warehouse->id],
                [
                    'on_hand' => $onHand[$i % count($onHand)],
                    'reserved' => random_int(0, 3),
                    'damaged' => random_int(0, 2),
                ]
            );
        }
    }

    /**
     * @param  array<int, array{model: User, region: string}>  $customers
     * @param  Collection<int, Book>  $books
     */
    private function seedOrders(array $customers, $books): void
    {
        $statuses = $this->weightedStatuses();
        $orderCount = 132;

        for ($i = 0; $i < $orderCount; $i++) {
            $customer = $customers[array_rand($customers)];
            $status = $statuses[array_rand($statuses)];
            $daysAgo = random_int(0, 89);
            $createdAt = now()->subDays($daysAgo)->setTime(random_int(8, 20), random_int(0, 59));

            $lineItems = $books->random(random_int(1, 3));
            $subtotal = 0.0;
            $rows = [];

            foreach ($lineItems as $book) {
                $qty = random_int(1, 3);
                $unit = (float) $book->effective_price;
                $lineTotal = $unit * $qty;
                $subtotal += $lineTotal;
                $rows[] = [
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'isbn' => $book->isbn,
                    'sku' => $book->sku,
                    'author_names' => $book->authors->pluck('name')->join(', '),
                    'publisher_name' => $book->publisher?->name,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'line_total' => $lineTotal,
                ];
            }

            $delivery = 5000.0;
            $grand = $subtotal + $delivery;
            $paymentStatus = $this->paymentStatusFor($status);
            $orderNumber = 'NS-'.(10001 + $i);

            $order = Order::query()->updateOrCreate(
                ['order_number' => $orderNumber],
                [
                    'user_id' => $customer['model']->id,
                    'customer_name' => $customer['model']->name,
                    'customer_email' => $customer['model']->email,
                    'customer_phone' => $customer['model']->phone ?? '+255700000000',
                    'status' => $status,
                    'payment_status' => $paymentStatus,
                    'payment_method' => $paymentStatus === 'paid' ? 'mpesa' : null,
                    'currency' => 'TZS',
                    'subtotal' => $subtotal,
                    'discount_total' => 0,
                    'tax_total' => 0,
                    'delivery_total' => $delivery,
                    'grand_total' => $grand,
                    'shipping_address' => ['city' => $customer['region'], 'country' => 'Tanzania'],
                    'delivery_method' => 'standard',
                    'warehouse_id' => null,
                    'placed_at' => $createdAt,
                    'paid_at' => $paymentStatus === 'paid' ? $createdAt->copy()->addHours(1) : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );

            $order->items()->delete();
            $order->items()->createMany($rows);

            if ($paymentStatus === 'paid') {
                Payment::query()->updateOrCreate(
                    ['order_id' => $order->id, 'internal_reference' => 'PAY-'.$orderNumber],
                    [
                        'user_id' => $customer['model']->id,
                        'provider' => 'mpesa',
                        'method' => 'mobile_money',
                        'amount' => $grand,
                        'currency' => 'TZS',
                        'status' => 'paid',
                        'paid_at' => $order->paid_at,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]
                );
            }

            $deliveryStatus = $this->deliveryStatusFor($status);
            if ($deliveryStatus !== null) {
                Delivery::query()->updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'tracking_number' => 'TRK'.str_pad((string) (10001 + $i), 6, '0', STR_PAD_LEFT),
                        'delivery_method' => 'standard',
                        'status' => $deliveryStatus,
                        'recipient_name' => $customer['model']->name,
                        'recipient_phone' => $customer['model']->phone,
                        'delivery_address' => ['city' => $customer['region'], 'country' => 'Tanzania'],
                        'assigned_at' => $createdAt->copy()->addHours(2),
                        'dispatched_at' => in_array($deliveryStatus, ['dispatched', 'in_transit', 'out_for_delivery', 'delivered', 'failed'], true) ? $createdAt->copy()->addHours(4) : null,
                        'delivered_at' => $deliveryStatus === 'delivered' ? $createdAt->copy()->addDays(2) : null,
                        'failed_at' => $deliveryStatus === 'failed' ? $createdAt->copy()->addDays(2) : null,
                        'failure_reason' => $deliveryStatus === 'failed' ? 'Recipient unavailable' : null,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]
                );
            }
        }
    }

    private function paymentStatusFor(string $status): string
    {
        return match ($status) {
            'awaiting_payment', 'pending_payment' => 'pending',
            'cancelled' => 'cancelled',
            default => 'paid',
        };
    }

    private function deliveryStatusFor(string $status): ?string
    {
        return match ($status) {
            'delivered', 'completed' => 'delivered',
            'dispatched' => 'dispatched',
            'in_transit' => 'in_transit',
            'out_for_delivery' => 'out_for_delivery',
            'delivery_failed' => 'failed',
            default => null,
        };
    }

    /**
     * Expand the status weights into a pickable list.
     *
     * @return array<int, string>
     */
    private function weightedStatuses(): array
    {
        $pool = [];
        foreach (self::STATUS_WEIGHTS as $status => $weight) {
            $pool = array_merge($pool, array_fill(0, $weight, $status));
        }

        return $pool;
    }
}
