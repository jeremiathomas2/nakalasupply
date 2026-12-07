<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Services\AdminResourceService;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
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

    public function __construct(
        private readonly AnalyticsService $analytics,
        private readonly AdminResourceService $resources,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $range = (int) $request->integer('range', 30);
        $range = in_array($range, [7, 30, 90], true) ? $range : 30;
        $module = $this->resolveModule($request);

        $statusGroups = OrderStatus::groups();

        $metrics = [
            'orders' => Order::query()->count(),
            'revenue' => (float) Payment::query()->where('status', PaymentStatus::Paid->value)->sum('amount'),
            'pending_orders' => Order::query()->whereIn('status', array_merge($statusGroups['aw'], $statusGroups['pr']))->count(),
            'delivered' => Order::query()->whereIn('status', $statusGroups['dl'])->count(),
            'books' => Book::query()->count(),
            'customers' => User::role('Customer')->count(),
            'deliveries_pending' => Delivery::query()->whereIn('status', ['pending', 'assigned', 'picked_up', 'dispatched', 'in_transit', 'out_for_delivery'])->count(),
        ];

        $dashboard = $this->dashboardPayload($metrics);
        $dashboard['range'] = $range;
        $dashboard['module'] = $module;
        $dashboard['urls'] = $this->moduleUrls();
        $dashboard['resources'] = $this->resources->modulesFor($user);
        $dashboard['resourceBase'] = url('/admin/resources');
        $dashboard['user'] = ['name' => $user?->name, 'role' => $user?->getRoleNames()->first()];
        $dashboard['analytics'] = $module === 'dashboard'
            ? $this->analytics->payload(['range' => $range.'d'])
            : null;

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
     * Build the JSON payload consumed by the admin dashboard SPA using SQL aggregates.
     *
     * @param  array<string, mixed>  $metrics
     * @return array<string, mixed>
     */
    private function dashboardPayload(array $metrics): array
    {
        $days = self::SERIES_DAYS;
        $start = now()->startOfDay()->subDays($days - 1);
        $dayIndex = static fn (string $date): int => (int) $start->diffInDays(Carbon::parse($date)->startOfDay());

        $revenue = array_fill(0, $days, 0.0);
        $orderSeries = array_fill(0, $days, 0);
        $pendingSeries = array_fill(0, $days, 0);
        $deliveredSeries = array_fill(0, $days, 0);

        $groups = OrderStatus::groups();
        $pendingList = $this->sqlIn(array_merge($groups['aw'], $groups['pr']));
        $deliveredList = $this->sqlIn($groups['dl']);
        $paidStatus = PaymentStatus::Paid->value;

        $dailyOrders = DB::table('orders')
            ->where('created_at', '>=', $start)
            ->selectRaw("
                date(created_at) as day,
                count(*) as total_orders,
                sum(case when payment_status = ? then grand_total else 0 end) as paid_revenue,
                sum(case when status in ({$pendingList}) then 1 else 0 end) as pending_orders,
                sum(case when status in ({$deliveredList}) then 1 else 0 end) as delivered_orders
            ", [$paidStatus])
            ->groupBy('day')
            ->get();

        foreach ($dailyOrders as $row) {
            $i = $dayIndex((string) $row->day);
            if ($i < 0 || $i >= $days) {
                continue;
            }

            $orderSeries[$i] = (int) $row->total_orders;
            $revenue[$i] = (float) $row->paid_revenue;
            $pendingSeries[$i] = (int) $row->pending_orders;
            $deliveredSeries[$i] = (int) $row->delivered_orders;
        }

        $newCustomerSeries = array_fill(0, $days, 0);
        $dailyCustomers = User::role('Customer')
            ->where('created_at', '>=', $start)
            ->selectRaw('date(created_at) as day, count(*) as total_customers')
            ->groupBy('day')
            ->get();

        foreach ($dailyCustomers as $row) {
            $i = $dayIndex((string) $row->day);
            if ($i >= 0 && $i < $days) {
                $newCustomerSeries[$i] = (int) $row->total_customers;
            }
        }

        $statusCounts = Order::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $status = [];
        foreach ($groups as $key => $states) {
            $status[$key] = (int) collect($states)->sum(fn (string $s): int => (int) ($statusCounts[$s] ?? 0));
        }

        $inventoryRows = $this->inventoryRows();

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
            'inventory' => $inventoryRows,
            'lowStock' => $this->lowStockSummary($inventoryRows),
            'delivery' => $this->deliveryPayload(),
            'orders' => $this->orderRows(),
            'customers' => $this->customerRows(),
            'approvals' => $this->approvalRows(),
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
     * @param  array<int, array{0: string, 1: string, 2: int, 3: int, 4: string, 5: int}>  $inventoryRows
     * @return array{count: int, units: int}
     */
    private function lowStockSummary(array $inventoryRows): array
    {
        $low = collect($inventoryRows)->filter(fn (array $r): bool => $r[2] <= $r[5]);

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
            ->with(['order:id,order_number,shipping_address', 'driver:id,name'])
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
                OrderStatus::groupKey($o->status),
                (int) $today->diffInDays($o->created_at->startOfDay()),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: int, 3: float}>
     */
    private function customerRows(): array
    {
        $topAggregates = DB::table('orders')
            ->whereNotNull('user_id')
            ->selectRaw('user_id, count(*) as order_count, sum(grand_total) as total_spent')
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->limit(20)
            ->get()
            ->keyBy('user_id');

        $userIds = $topAggregates->keys()->all();
        if ($userIds === []) {
            return User::role('Customer')
                ->limit(20)
                ->get(['id', 'name'])
                ->map(fn (User $u): array => [$u->name, '—', 0, 0.0])
                ->all();
        }

        $users = User::query()->whereIn('id', $userIds)->get(['id', 'name'])->keyBy('id');
        $latestOrders = Order::query()
            ->whereIn('user_id', $userIds)
            ->latest()
            ->get(['user_id', 'shipping_address'])
            ->unique('user_id')
            ->keyBy('user_id');

        return collect($topAggregates)
            ->map(function ($agg) use ($users, $latestOrders): ?array {
                $user = $users->get($agg->user_id);
                if (! $user) {
                    return null;
                }

                $address = $latestOrders->get($agg->user_id)?->shipping_address ?? [];
                $region = data_get($address, 'city') ?? data_get($address, 'region') ?? '—';

                return [
                    $user->name,
                    (string) $region,
                    (int) $agg->order_count,
                    (float) $agg->total_spent,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: float}>
     */
    private function approvalRows(): array
    {
        return Order::query()
            ->whereIn('payment_status', PaymentStatus::groups()['pending'])
            ->latest()
            ->limit(4)
            ->get(['order_number', 'customer_name', 'grand_total'])
            ->map(fn (Order $o): array => [$o->order_number, $o->customer_name, (float) $o->grand_total])
            ->values()
            ->all();
    }

    /**
     * @param  list<string>  $values
     */
    private function sqlIn(array $values): string
    {
        return collect($values)
            ->map(fn (string $v): string => "'".str_replace("'", "''", $v)."'")
            ->implode(',');
    }
}
