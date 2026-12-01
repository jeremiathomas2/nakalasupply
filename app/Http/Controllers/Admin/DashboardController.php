<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** @var int Number of trailing days aggregated into the trend series. */
    private const SERIES_DAYS = 90;

    /**
     * Admin modules exposed as their own routes. "dashboard" (Overview +
     * Analytics combined) maps to the dashboard root; every other key maps
     * to /admin/{module}.
     *
     * @var list<string>
     */
    public const MODULES = [
        'dashboard', 'orders', 'customers', 'promotions', 'reviews',
        'catalogue', 'inventory', 'warehouse', 'procurement',
        'fulfillment', 'delivery', 'finance', 'access', 'settings',
    ];

    public function __construct(private readonly AnalyticsService $analytics) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $range = (int) $request->integer('range', 30);
        $range = in_array($range, [7, 30, 90], true) ? $range : 30;

        $metrics = [
            'orders' => Order::count(),
            'revenue' => (float) Payment::where('status', 'paid')->sum('amount'),
            'pending_orders' => Order::whereIn('status', array_merge(Order::STATUS_GROUPS['aw'], Order::STATUS_GROUPS['pr']))->count(),
            'delivered' => Order::whereIn('status', Order::STATUS_GROUPS['dl'])->count(),
            'books' => Book::count(),
            'customers' => User::role('Customer')->count(),
            'deliveries_pending' => Delivery::whereIn('status', ['pending', 'assigned', 'picked_up', 'dispatched', 'in_transit', 'out_for_delivery'])->count(),
        ];

        $dashboard = $this->dashboardPayload($metrics);
        $dashboard['range'] = $range;
        $dashboard['module'] = $this->resolveModule($request);
        $dashboard['urls'] = $this->moduleUrls();
        $dashboard['user'] = ['name' => $user?->name, 'role' => $user?->getRoleNames()->first()];
        $dashboard['analytics'] = $this->analytics->payload(['range' => $range.'d']);

        return view('admin.dashboard', ['dashboard' => $dashboard]);
    }

    /**
     * Resolve the active admin module from the matched route name.
     */
    private function resolveModule(Request $request): string
    {
        $module = Str::after($request->route()?->getName() ?? '', 'admin.');

        return in_array($module, self::MODULES, true) ? $module : 'dashboard';
    }

    /**
     * Map every module key to its resolved URL so the SPA can navigate by route.
     *
     * @return array<string, string>
     */
    private function moduleUrls(): array
    {
        $urls = [];

        foreach (self::MODULES as $module) {
            $urls[$module] = route('admin.'.$module);
        }

        return $urls;
    }

    /**
     * Build the full JSON payload consumed by the admin dashboard SPA.
     *
     * @param  array<string, mixed>  $metrics
     * @return array<string, mixed>
     */
    private function dashboardPayload(array $metrics): array
    {
        $days = self::SERIES_DAYS;
        $start = now()->startOfDay()->subDays($days - 1);
        $dayIndex = static fn ($date): int => (int) $start->diffInDays(Carbon::parse($date)->startOfDay());

        $revenue = array_fill(0, $days, 0.0);
        $orderSeries = array_fill(0, $days, 0);
        $pendingSeries = array_fill(0, $days, 0);
        $deliveredSeries = array_fill(0, $days, 0);

        $pendingStates = array_merge(Order::STATUS_GROUPS['aw'], Order::STATUS_GROUPS['pr']);
        $deliveredStates = Order::STATUS_GROUPS['dl'];

        foreach (Order::query()->where('created_at', '>=', $start)->get(['status', 'payment_status', 'grand_total', 'created_at']) as $order) {
            $i = $dayIndex($order->created_at);
            if ($i < 0 || $i >= $days) {
                continue;
            }
            $orderSeries[$i]++;
            if ($order->payment_status === 'paid') {
                $revenue[$i] += (float) $order->grand_total;
            }
            if (in_array($order->status, $pendingStates, true)) {
                $pendingSeries[$i]++;
            }
            if (in_array($order->status, $deliveredStates, true)) {
                $deliveredSeries[$i]++;
            }
        }

        $newCustomerSeries = array_fill(0, $days, 0);
        foreach (User::role('Customer')->where('created_at', '>=', $start)->get(['created_at']) as $customer) {
            $i = $dayIndex($customer->created_at);
            if ($i >= 0 && $i < $days) {
                $newCustomerSeries[$i]++;
            }
        }

        $statusCounts = Order::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $status = [];
        foreach (Order::STATUS_GROUPS as $key => $states) {
            $status[$key] = (int) collect($states)->sum(fn (string $s): int => (int) ($statusCounts[$s] ?? 0));
        }

        return [
            'metrics' => $metrics,
            'daily' => [
                'revenue' => array_values($revenue),
                'orders' => $orderSeries,
                'pending' => $pendingSeries,
                'delivered' => $deliveredSeries,
                'newCustomers' => $newCustomerSeries,
            ],
            'status' => $status,
            'top' => $this->topBooks(),
            'inventory' => $this->inventoryRows(),
            'lowStock' => $this->lowStockSummary(),
            'delivery' => $this->deliveryPayload(),
            'orders' => $this->orderRows(),
            'customers' => $this->customerRows(),
            'approvals' => $this->approvalRows(),
            'catalogue' => $this->catalogueRows(),
        ];
    }

    /**
     * @return array<int, array{0: string, 1: int}>
     */
    private function topBooks(): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->selectRaw('order_items.book_title as title, sum(order_items.quantity) as units')
            ->groupBy('order_items.book_title')
            ->orderByDesc('units')
            ->limit(5)
            ->get();

        if ($rows->isEmpty()) {
            $rows = Book::query()
                ->withCount('orderItems')
                ->orderByDesc('order_items_count')
                ->limit(5)
                ->get()
                ->map(fn (Book $b) => (object) ['title' => $b->title, 'units' => $b->order_items_count]);
        }

        return $rows->map(fn ($r): array => [(string) $r->title, (int) $r->units])->all();
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: int, 3: int, 4: string, 5: int}>
     */
    private function inventoryRows(): array
    {
        return Inventory::query()
            ->with(['book:id,title,sku,min_stock', 'storageLocation:id,code', 'warehouse:id,code'])
            ->get()
            ->map(fn (Inventory $inv): array => [
                $inv->book->title ?? '—',
                $inv->book->sku ?? '',
                (int) $inv->on_hand,
                (int) $inv->reserved,
                $inv->storageLocation->code ?? $inv->warehouse->code ?? '—',
                (int) ($inv->book->min_stock ?? 5),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array{count: int, units: int}
     */
    private function lowStockSummary(): array
    {
        $low = collect($this->inventoryRows())->filter(fn (array $r): bool => $r[2] <= $r[5]);

        return [
            'count' => $low->count(),
            'units' => (int) $low->sum(fn (array $r): int => $r[2]),
        ];
    }

    /**
     * @return array{dl: int, tr: int, fl: int, rows: array<int, array<int, string>>}
     */
    private function deliveryPayload(): array
    {
        $deliveries = Delivery::query()
            ->with(['order:id,order_number', 'driver:id,name'])
            ->latest()
            ->limit(60)
            ->get();

        $rows = $deliveries->map(function (Delivery $d): array {
            $zone = data_get($d->delivery_address, 'city')
                ?? data_get($d->delivery_address, 'region')
                ?? data_get($d->order?->shipping_address, 'city')
                ?? '—';

            return [
                $d->order->order_number ?? $d->tracking_number,
                $zone,
                $d->driver->name ?? 'Own fleet',
                $this->deliveryStatusKey($d->status),
            ];
        })->values()->all();

        $counts = ['dl' => 0, 'tr' => 0, 'fl' => 0];
        foreach ($rows as $row) {
            $counts[$row[3]]++;
        }

        return ['dl' => $counts['dl'], 'tr' => $counts['tr'], 'fl' => $counts['fl'], 'rows' => $rows];
    }

    private function deliveryStatusKey(string $status): string
    {
        return match ($status) {
            'delivered' => 'dl',
            'failed', 'returned' => 'fl',
            default => 'tr',
        };
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: int, 3: float, 4: string, 5: int}>
     */
    private function orderRows(): array
    {
        $today = now()->startOfDay();

        return Order::query()
            ->withCount('items')
            ->latest()
            ->limit(100)
            ->get()
            ->map(fn (Order $o): array => [
                $o->order_number,
                $o->customer_name,
                (int) $o->items_count,
                (float) $o->grand_total,
                $this->orderStatusKey($o->status),
                (int) $today->diffInDays($o->created_at->startOfDay()),
            ])
            ->values()
            ->all();
    }

    private function orderStatusKey(string $status): string
    {
        foreach (Order::STATUS_GROUPS as $key => $states) {
            if (in_array($status, $states, true)) {
                return $key;
            }
        }

        return 'aw';
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: int, 3: float}>
     */
    private function customerRows(): array
    {
        $aggregate = Order::query()
            ->whereNotNull('user_id')
            ->selectRaw('user_id, count(*) as c, sum(grand_total) as s')
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $regions = Order::query()
            ->whereNotNull('user_id')
            ->latest()
            ->get(['user_id', 'shipping_address'])
            ->groupBy('user_id')
            ->map(fn ($group) => data_get($group->first()->shipping_address, 'city')
                ?? data_get($group->first()->shipping_address, 'region'));

        return User::role('Customer')
            ->get()
            ->map(function (User $u) use ($aggregate, $regions): array {
                $agg = $aggregate->get($u->id);

                return [
                    $u->name,
                    $regions->get($u->id) ?? '—',
                    (int) ($agg->c ?? 0),
                    (float) ($agg->s ?? 0),
                ];
            })
            ->sortByDesc(fn (array $r): float => $r[3])
            ->take(20)
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: float}>
     */
    private function approvalRows(): array
    {
        return Order::query()
            ->whereIn('payment_status', ['pending', 'initiated', 'awaiting_confirmation'])
            ->latest()
            ->limit(4)
            ->get()
            ->map(fn (Order $o): array => [$o->order_number, $o->customer_name, (float) $o->grand_total])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: float, 3: int, 4: string}>
     */
    private function catalogueRows(): array
    {
        return Book::query()
            ->withSum('inventories', 'on_hand')
            ->latest()
            ->limit(100)
            ->get()
            ->map(fn (Book $b): array => [
                $b->title,
                $b->sku,
                (float) $b->effective_price,
                (int) ($b->inventories_sum_on_hand ?? 0),
                $b->status,
            ])
            ->values()
            ->all();
    }
}
