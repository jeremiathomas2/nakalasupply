<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Turns real order/payment/delivery/customer records into the aggregated
 * datasets consumed by the admin dashboard analytics module.
 *
 * Every figure is derived from the database for the requested period and its
 * equivalent previous period — nothing is sampled, randomised or hard-coded.
 */
class AnalyticsService
{
    /** @var array<int, string> */
    public const RANGES = ['today', 'yesterday', '7d', '30d', '90d', 'this_month', 'last_month', 'this_year', 'custom'];

    /** @var array<int, string> */
    public const GRANULARITIES = ['auto', 'hour', 'day', 'week', 'month', 'quarter'];

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function payload(array $filters, bool $fresh = false): array
    {
        $period = $this->resolvePeriod($filters);
        $status = $this->normaliseStatus($filters['status'] ?? 'all');
        $category = $this->normaliseCategory($filters['category'] ?? 'all');
        $granularity = $this->resolveGranularity($filters['granularity'] ?? 'auto', $period);
        $compare = filter_var($filters['compare'] ?? true, FILTER_VALIDATE_BOOLEAN);

        $cacheKey = sprintf(
            'analytics:%s:%s:%s:%s:%s:%s:%d',
            $period['range'],
            $period['from']->toDateString(),
            $period['to']->toDateString(),
            $status,
            $category,
            $granularity,
            $compare ? 1 : 0,
        );

        $compute = fn (): array => $this->buildPayload($period, $status, $category, $granularity, $compare);

        if ($fresh || app()->runningUnitTests()) {
            return $compute();
        }

        return Cache::remember($cacheKey, now()->addSeconds(60), $compute);
    }

    /**
     * @param  array{range: string, label: string, from: Carbon, to: Carbon, prevFrom: Carbon, prevTo: Carbon}  $period
     * @return array<string, mixed>
     */
    private function buildPayload(array $period, string $status, string $category, string $granularity, bool $compare): array
    {

        $current = $this->orders($period['from'], $period['to'], $status, $category);
        $previous = $this->orders($period['prevFrom'], $period['prevTo'], $status, $category);

        $buckets = $this->buckets($period['from'], $period['to'], $granularity);
        $prevBuckets = $this->buckets($period['prevFrom'], $period['prevTo'], $granularity);
        $categoryRevenue = $this->categoryRevenue($period, $status, $category);

        return [
            'filters' => [
                'range' => $period['range'],
                'from' => $period['from']->toDateString(),
                'to' => $period['to']->toDateString(),
                'status' => $status,
                'category' => $category,
                'granularity' => $granularity,
                'compare' => $compare,
            ],
            'period' => [
                'label' => $period['label'],
                'from' => $period['from']->toDateString(),
                'to' => $period['to']->toDateString(),
                'prevFrom' => $period['prevFrom']->toDateString(),
                'prevTo' => $period['prevTo']->toDateString(),
                'days' => (int) $period['from']->diffInDays($period['to']) + 1,
            ],
            'options' => [
                'categories' => Category::query()
                    ->where('is_active', true)
                    ->orderBy('display_order')
                    ->get(['slug', 'name'])
                    ->map(fn (Category $c): array => ['slug' => $c->slug, 'name' => $c->name])
                    ->all(),
            ],
            'kpis' => $this->kpis($current, $previous, $period),
            'trend' => $this->trend($current, $previous, $buckets, $prevBuckets, $compare),
            'distributions' => [
                'status' => $this->statusDistribution($current),
                'payment' => $this->paymentDistribution($current),
                'categories' => $categoryRevenue,
            ],
            'comparison' => $this->comparison($status, $category),
            'regions' => $this->regions($current),
            'activity' => $this->activity($current, $period, $status, $category),
            'funnel' => $this->funnel($current),
            'table' => $this->bookTable($period, $status, $category),
            'generatedAt' => now()->toIso8601String(),
        ];
    }

    /**
     * Resolve the selected range (and its equivalent previous window) into dates.
     *
     * @param  array<string, mixed>  $filters
     * @return array{range: string, label: string, from: Carbon, to: Carbon, prevFrom: Carbon, prevTo: Carbon}
     */
    private function resolvePeriod(array $filters): array
    {
        $range = in_array($filters['range'] ?? '30d', self::RANGES, true) ? $filters['range'] : '30d';
        $today = Carbon::today();
        $label = '';

        switch ($range) {
            case 'today':
                $from = $today->copy();
                $to = $today->copy()->endOfDay();
                $label = 'Today';
                $prevFrom = $from->copy()->subDay();
                $prevTo = $to->copy()->subDay();
                break;
            case 'yesterday':
                $from = $today->copy()->subDay();
                $to = $from->copy()->endOfDay();
                $label = 'Yesterday';
                $prevFrom = $from->copy()->subDay();
                $prevTo = $to->copy()->subDay();
                break;
            case '7d':
                $from = $today->copy()->subDays(6);
                $to = $today->copy()->endOfDay();
                $label = 'Last 7 days';
                [$prevFrom, $prevTo] = $this->shift($from, $to);
                break;
            case '90d':
                $from = $today->copy()->subDays(89);
                $to = $today->copy()->endOfDay();
                $label = 'Last 90 days';
                [$prevFrom, $prevTo] = $this->shift($from, $to);
                break;
            case 'this_month':
                $from = $today->copy()->startOfMonth();
                $to = $today->copy()->endOfMonth();
                $label = 'This month';
                $prevFrom = $from->copy()->subMonthNoOverflow()->startOfMonth();
                $prevTo = $prevFrom->copy()->endOfMonth();
                break;
            case 'last_month':
                $from = $today->copy()->subMonthNoOverflow()->startOfMonth();
                $to = $from->copy()->endOfMonth();
                $label = 'Last month';
                $prevFrom = $from->copy()->subMonthNoOverflow()->startOfMonth();
                $prevTo = $prevFrom->copy()->endOfMonth();
                break;
            case 'this_year':
                $from = $today->copy()->startOfYear();
                $to = $today->copy()->endOfYear();
                $label = 'This year';
                $prevFrom = $from->copy()->subYear()->startOfYear();
                $prevTo = $prevFrom->copy()->endOfYear();
                break;
            case 'custom':
            default:
                $from = $this->parseDate($filters['from'] ?? null, $today->copy()->subDays(29))->startOfDay();
                $to = $this->parseDate($filters['to'] ?? null, $today->copy())->endOfDay();
                if ($from->greaterThan($to)) {
                    [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
                }
                $range = 'custom';
                $label = $from->format('j M Y').' – '.$to->format('j M Y');
                [$prevFrom, $prevTo] = $this->shift($from, $to);
                break;
        }

        return compact('range', 'label', 'from', 'to', 'prevFrom', 'prevTo');
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function shift(Carbon $from, Carbon $to): array
    {
        $length = (int) $from->diffInDays($to) + 1;
        $prevTo = $from->copy()->subDay()->endOfDay();
        $prevFrom = $prevTo->copy()->subDays($length - 1)->startOfDay();

        return [$prevFrom, $prevTo];
    }

    private function parseDate(mixed $value, Carbon $fallback): Carbon
    {
        if (is_string($value) && $value !== '') {
            try {
                return Carbon::parse($value);
            } catch (\Throwable) {
                // fall through to the default
            }
        }

        return $fallback;
    }

    private function resolveGranularity(string $granularity, array $period): string
    {
        if (in_array($granularity, self::GRANULARITIES, true) && $granularity !== 'auto') {
            return $granularity;
        }

        $days = (int) $period['from']->diffInDays($period['to']) + 1;

        return match (true) {
            $days <= 2 => 'hour',
            $days <= 35 => 'day',
            $days <= 120 => 'week',
            $days <= 800 => 'month',
            default => 'quarter',
        };
    }

    private function normaliseStatus(mixed $status): string
    {
        return is_string($status) && array_key_exists($status, OrderStatus::groups()) ? $status : 'all';
    }

    private function normaliseCategory(mixed $category): string
    {
        return is_string($category) && $category !== '' ? $category : 'all';
    }

    /**
     * Load the lightweight order rows for a window, applying active filters.
     *
     * @return Collection<int, Order>
     */
    private function orders(Carbon $from, Carbon $to, string $status, string $category): Collection
    {
        return Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->when($status !== 'all', fn ($q) => $q->whereIn('status', OrderStatus::groups()[$status]))
            ->when($category !== 'all', fn ($q) => $q->whereHas(
                'items.book.categories',
                fn ($c) => $c->where('slug', $category)
            ))
            ->get(['id', 'status', 'payment_status', 'grand_total', 'created_at', 'user_id', 'customer_name', 'shipping_address']);
    }

    /**
     * Build ordered time buckets covering the given window.
     *
     * @return array<int, array{label: string, start: Carbon, end: Carbon}>
     */
    private function buckets(Carbon $from, Carbon $to, string $granularity): array
    {
        $out = [];
        $cursor = match ($granularity) {
            'hour' => $from->copy()->startOfHour(),
            'week' => $from->copy()->startOfWeek(),
            'month' => $from->copy()->startOfMonth(),
            'quarter' => $from->copy()->startOfQuarter(),
            default => $from->copy()->startOfDay(),
        };

        $guard = 0;
        while ($cursor->lessThanOrEqualTo($to) && $guard++ < 4000) {
            $end = match ($granularity) {
                'hour' => $cursor->copy()->addHour(),
                'week' => $cursor->copy()->addWeek(),
                'month' => $cursor->copy()->addMonthNoOverflow(),
                'quarter' => $cursor->copy()->addQuarter(),
                default => $cursor->copy()->addDay(),
            };

            $label = match ($granularity) {
                'hour' => $cursor->format('H:00'),
                'week' => $cursor->format('j M'),
                'month' => $cursor->format('M Y'),
                'quarter' => 'Q'.$cursor->quarter.' '.$cursor->format('Y'),
                default => $cursor->format('j M'),
            };

            $out[] = ['label' => $label, 'start' => $cursor->copy(), 'end' => $end->copy()];
            $cursor = $end;
        }

        return $out;
    }

    /**
     * @param  array<int, array{label: string, start: Carbon, end: Carbon}>  $buckets
     * @return array<int, array{label: string, orders: int, revenue: float}>
     */
    private function fillBuckets(Collection $orders, array $buckets): array
    {
        $rows = array_map(fn (array $b): array => ['label' => $b['label'], 'orders' => 0, 'revenue' => 0.0], $buckets);

        foreach ($orders as $order) {
            foreach ($buckets as $i => $bucket) {
                if ($order->created_at->gte($bucket['start']) && $order->created_at->lt($bucket['end'])) {
                    $rows[$i]['orders']++;
                    if ($order->payment_status === 'paid') {
                        $rows[$i]['revenue'] += (float) $order->grand_total;
                    }
                    break;
                }
            }
        }

        return $rows;
    }

    /**
     * @param  Collection<int, Order>  $current
     * @param  Collection<int, Order>  $previous
     * @param  array<int, array{label: string, start: Carbon, end: Carbon}>  $buckets
     * @param  array<int, array{label: string, start: Carbon, end: Carbon}>  $prevBuckets
     * @return array<string, mixed>
     */
    private function trend(Collection $current, Collection $previous, array $buckets, array $prevBuckets, bool $compare): array
    {
        $cur = $this->fillBuckets($current, $buckets);
        $prev = $this->fillBuckets($previous, $prevBuckets);

        return [
            'labels' => array_column($cur, 'label'),
            'prevLabels' => array_column($prev, 'label'),
            'orders' => array_column($cur, 'orders'),
            'revenue' => array_column($cur, 'revenue'),
            'prevOrders' => array_column($prev, 'orders'),
            'prevRevenue' => array_column($prev, 'revenue'),
            'compare' => $compare && count($prev) === count($cur),
        ];
    }

    /**
     * @param  Collection<int, Order>  $current
     * @param  Collection<int, Order>  $previous
     * @param  array<string, mixed>  $period
     * @return array<int, array<string, mixed>>
     */
    private function kpis(Collection $current, Collection $previous, array $period): array
    {
        $groups = OrderStatus::groups();
        $metric = function (Collection $rows) use ($groups): array {
            $paid = $rows->where('payment_status', PaymentStatus::Paid->value);
            $revenue = (float) $paid->sum(fn (Order $o): float => (float) $o->grand_total);
            $completed = $rows->filter(fn (Order $o): bool => in_array($o->status, $groups['dl'], true))->count();
            $pending = $rows->filter(fn (Order $o): bool => in_array($o->status, array_merge($groups['aw'], $groups['pr'], $groups['pk']), true))->count();

            return [
                'orders' => $rows->count(),
                'revenue' => $revenue,
                'completed' => $completed,
                'pending' => $pending,
                'paidCount' => $paid->count(),
                'aov' => $paid->count() > 0 ? $revenue / $paid->count() : 0.0,
            ];
        };

        $c = $metric($current);
        $p = $metric($previous);

        $newCustomers = User::role('Customer')
            ->whereBetween('created_at', [$period['from'], $period['to']])
            ->count();
        $prevNewCustomers = User::role('Customer')
            ->whereBetween('created_at', [$period['prevFrom'], $period['prevTo']])
            ->count();

        $sparkSource = $this->fillBuckets($current, $this->buckets($period['from'], $period['to'], $this->sparkGranularity($period)));
        $sparkOrders = array_column($sparkSource, 'orders');
        $sparkRevenue = array_column($sparkSource, 'revenue');

        $completionRate = $c['orders'] > 0 ? round($c['completed'] / $c['orders'] * 100, 1) : 0.0;
        $prevCompletionRate = $p['orders'] > 0 ? round($p['completed'] / $p['orders'] * 100, 1) : 0.0;

        return [
            $this->kpi('revenue', 'Revenue', $c['revenue'], $p['revenue'], 'currency', $sparkRevenue),
            $this->kpi('orders', 'Orders', $c['orders'], $p['orders'], 'number', $sparkOrders),
            $this->kpi('completed', 'Completed orders', $c['completed'], $p['completed'], 'number', $sparkOrders),
            $this->kpi('pending', 'Pending orders', $c['pending'], $p['pending'], 'number', $sparkOrders),
            $this->kpi('aov', 'Average order value', $c['aov'], $p['aov'], 'currency', $sparkRevenue),
            $this->kpi('newCustomers', 'New customers', $newCustomers, $prevNewCustomers, 'number', $sparkOrders, [
                'completionRate' => $completionRate,
                'prevCompletionRate' => $prevCompletionRate,
            ]),
        ];
    }

    private function sparkGranularity(array $period): string
    {
        $days = (int) $period['from']->diffInDays($period['to']) + 1;

        return $days <= 31 ? 'day' : 'week';
    }

    /**
     * @param  array<int, float|int>  $spark
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private function kpi(string $key, string $label, float|int $value, float|int $prev, string $format, array $spark, array $extra = []): array
    {
        $delta = $prev > 0 ? round(($value - $prev) / $prev * 100, 1) : null;

        return array_merge([
            'key' => $key,
            'label' => $label,
            'value' => $value,
            'prev' => $prev,
            'delta' => $delta,
            'format' => $format,
            'spark' => array_values(array_map(fn ($v) => round((float) $v, 2), $spark)),
        ], $extra);
    }

    /**
     * @param  Collection<int, Order>  $current
     * @return array<string, mixed>
     */
    private function statusDistribution(Collection $current): array
    {
        $keys = array_keys(OrderStatus::groups());
        $counts = array_fill_keys($keys, 0);

        foreach ($current as $order) {
            $counts[OrderStatus::groupKey($order->status)]++;
        }

        return ['keys' => $keys, 'counts' => array_values($counts), 'total' => $current->count()];
    }

    /**
     * @param  Collection<int, Order>  $current
     * @return array<string, mixed>
     */
    private function paymentDistribution(Collection $current): array
    {
        $paymentGroups = PaymentStatus::groups();
        $counts = [];
        foreach ($paymentGroups as $group => $states) {
            $counts[$group] = $current->filter(fn (Order $o): bool => in_array($o->payment_status, $states, true))->count();
        }

        return ['keys' => array_keys($paymentGroups), 'counts' => array_values($counts)];
    }

    /**
     * Revenue / units / distinct orders per category for the window. Each book
     * is attributed to a single primary category (lowest id) so orders that
     * span categories are never double counted.
     *
     * @param  array<string, mixed>  $period
     * @return array<string, mixed>
     */
    private function categoryRevenue(array $period, string $status, string $category): array
    {
        $rows = $this->baseItemQuery($period['from'], $period['to'], $status, $category)
            ->selectRaw("coalesce(c.name, 'Uncategorised') as name, {$this->paidRevenue()} as revenue, sum(oi.quantity) as units, count(distinct o.id) as orders")
            ->groupBy('name')
            ->orderByDesc('revenue')
            ->get();

        return [
            'labels' => $rows->pluck('name')->all(),
            'revenue' => $rows->map(fn ($r): float => round((float) $r->revenue, 2))->all(),
            'units' => $rows->map(fn ($r): int => (int) $r->units)->all(),
            'orders' => $rows->map(fn ($r): int => (int) $r->orders)->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $period
     * @return array<string, mixed>
     */
    private function bookTable(array $period, string $status, string $category): array
    {
        $groups = OrderStatus::groups();
        $completedValues = $groups['dl'];
        $pendingValues = array_merge($groups['aw'], $groups['pr'], $groups['pk']);
        $failedValues = $groups['fl'];

        $completedPlaceholders = $this->placeholders($completedValues);
        $pendingPlaceholders = $this->placeholders($pendingValues);
        $failedPlaceholders = $this->placeholders($failedValues);

        $rows = $this->baseItemQuery($period['from'], $period['to'], $status, $category)
            ->selectRaw(
                "
                oi.book_title as title,
                coalesce(c.name, 'Uncategorised') as category,
                count(distinct o.id) as orders,
                sum(oi.quantity) as units,
                {$this->paidRevenue()} as revenue,
                count(distinct case when o.status in ({$completedPlaceholders}) then o.id end) as completed,
                count(distinct case when o.status in ({$pendingPlaceholders}) then o.id end) as pending,
                count(distinct case when o.status in ({$failedPlaceholders}) then o.id end) as failed
                ",
                array_merge($completedValues, $pendingValues, $failedValues)
            )
            ->groupBy('oi.book_title', 'category')
            ->orderByDesc('revenue')
            ->limit(200)
            ->get();

        $prevRevenue = $this->baseItemQuery($period['prevFrom'], $period['prevTo'], $status, $category)
            ->selectRaw('oi.book_title as title, '.$this->paidRevenue().' as revenue')
            ->groupBy('oi.book_title')
            ->pluck('revenue', 'title');

        $totalRevenue = (float) $rows->sum('revenue');

        return [
            'totalRevenue' => $totalRevenue,
            'rows' => $rows->map(function ($r) use ($prevRevenue, $totalRevenue): array {
                $revenue = (float) $r->revenue;
                $prev = (float) ($prevRevenue[$r->title] ?? 0);

                return [
                    'title' => $r->title,
                    'category' => $r->category,
                    'orders' => (int) $r->orders,
                    'units' => (int) $r->units,
                    'revenue' => round($revenue, 2),
                    'completed' => (int) $r->completed,
                    'pending' => (int) $r->pending,
                    'failed' => (int) $r->failed,
                    'share' => $totalRevenue > 0 ? round($revenue / $totalRevenue * 100, 1) : 0.0,
                    'growth' => $prev > 0 ? round(($revenue - $prev) / $prev * 100, 1) : null,
                ];
            })->all(),
        ];
    }

    private function baseItemQuery(Carbon $from, Carbon $to, string $status, string $category): QueryBuilder
    {
        return DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->leftJoin(DB::raw('(select book_id, min(category_id) as cat from book_category group by book_id) as pc'), 'pc.book_id', '=', 'oi.book_id')
            ->leftJoin('categories as c', 'c.id', '=', 'pc.cat')
            ->whereBetween('o.created_at', [$from, $to])
            ->when($status !== 'all', fn ($q) => $q->whereIn('o.status', OrderStatus::groups()[$status]))
            ->when($category !== 'all', fn ($q) => $q->where('c.slug', $category));
    }

    /**
     * @param  list<string>  $values
     */
    private function placeholders(array $values): string
    {
        return implode(',', array_fill(0, count($values), '?'));
    }

    /**
     * SQL fragment that sums order-item revenue for paid orders only, so line
     * item aggregates stay consistent with the paid-only KPI figures.
     */
    private function paidRevenue(): string
    {
        return "sum(case when o.payment_status = 'paid' then oi.line_total else 0 end)";
    }

    /**
     * @return array<string, mixed>
     */
    private function comparison(string $status, string $category): array
    {
        $today = Carbon::today();
        $groups = OrderStatus::groups();

        $window = function (Carbon $from, Carbon $to) use ($status, $category, $groups): array {
            $row = Order::query()
                ->whereBetween('created_at', [$from, $to])
                ->when($status !== 'all', fn ($q) => $q->whereIn('status', $groups[$status]))
                ->when($category !== 'all', fn ($q) => $q->whereHas(
                    'items.book.categories',
                    fn ($c) => $c->where('slug', $category)
                ))
                ->selectRaw('count(*) as orders_count, coalesce(sum(case when payment_status = ? then grand_total else 0 end), 0) as paid_revenue', [PaymentStatus::Paid->value])
                ->first();

            return [
                'orders' => (int) ($row?->orders_count ?? 0),
                'revenue' => (float) ($row?->paid_revenue ?? 0),
            ];
        };

        $thisMonth = $window($today->copy()->startOfMonth(), $today->copy()->endOfMonth());
        $lastMonth = $window($today->copy()->subMonthNoOverflow()->startOfMonth(), $today->copy()->subMonthNoOverflow()->endOfMonth());
        $thisYear = $window($today->copy()->startOfYear(), $today->copy()->endOfYear());
        $lastYear = $window($today->copy()->subYear()->startOfYear(), $today->copy()->subYear()->endOfYear());

        $categoryComparison = $this->categoryComparison($category, $status);

        return [
            'mom' => $this->comparisonBlock('This month vs last month', $thisMonth, $lastMonth),
            'yoy' => $this->comparisonBlock('This year vs last year', $thisYear, $lastYear),
            'categories' => $categoryComparison,
        ];
    }

    /**
     * @param  array{orders: int, revenue: float}  $current
     * @param  array{orders: int, revenue: float}  $previous
     * @return array<string, mixed>
     */
    private function comparisonBlock(string $label, array $current, array $previous): array
    {
        return [
            'label' => $label,
            'current' => $current,
            'previous' => $previous,
            'delta' => [
                'orders' => $previous['orders'] > 0 ? round(($current['orders'] - $previous['orders']) / $previous['orders'] * 100, 1) : null,
                'revenue' => $previous['revenue'] > 0 ? round(($current['revenue'] - $previous['revenue']) / $previous['revenue'] * 100, 1) : null,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function categoryComparison(string $category, string $status): array
    {
        $today = Carbon::today();
        $from = $today->copy()->subDays(29)->startOfDay();
        $to = $today->copy()->endOfDay();
        $prevFrom = $from->copy()->subDays(30)->startOfDay();
        $prevTo = $from->copy()->subDay()->endOfDay();

        $current = $this->categoryRevenue(['from' => $from, 'to' => $to], $status, $category);
        $previous = $this->categoryRevenue(['from' => $prevFrom, 'to' => $prevTo], $status, $category);
        $prevMap = array_combine($previous['labels'], $previous['revenue']) ?: [];

        $labels = array_slice($current['labels'], 0, 6);

        return [
            'labels' => $labels,
            'current' => array_slice($current['revenue'], 0, 6),
            'previous' => array_map(fn (string $l): float => (float) ($prevMap[$l] ?? 0), $labels),
        ];
    }

    /**
     * @param  Collection<int, Order>  $current
     * @return array<string, mixed>
     */
    private function regions(Collection $current): array
    {
        $agg = [];
        foreach ($current as $order) {
            $address = $order->shipping_address ?? [];
            $region = data_get($address, 'region') ?? data_get($address, 'city') ?? 'Unknown';
            $agg[$region] ??= ['orders' => 0, 'revenue' => 0.0];
            $agg[$region]['orders']++;
            if ($order->payment_status === 'paid') {
                $agg[$region]['revenue'] += (float) $order->grand_total;
            }
        }

        uasort($agg, fn (array $a, array $b): int => $b['orders'] <=> $a['orders']);
        $top = array_slice($agg, 0, 8, true);

        return [
            'labels' => array_keys($top),
            'orders' => array_map(fn (array $r): int => $r['orders'], $top),
            'revenue' => array_map(fn (array $r): float => round($r['revenue'], 2), $top),
        ];
    }

    /**
     * @param  Collection<int, Order>  $current
     * @param  array<string, mixed>  $period
     * @return array<string, mixed>
     */
    private function activity(Collection $current, array $period, string $status, string $category): array
    {
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $matrix = array_fill(0, 7, array_fill(0, 24, 0));
        $hourTotals = array_fill(0, 24, 0);
        $dayTotals = array_fill(0, 7, 0);

        foreach ($current as $order) {
            $d = (int) $order->created_at->isoWeekday() - 1;
            $h = (int) $order->created_at->hour;
            $matrix[$d][$h]++;
            $hourTotals[$h]++;
            $dayTotals[$d]++;
        }

        $peakHour = array_search(max($hourTotals), $hourTotals, true);
        $peakDay = array_search(max($dayTotals), $dayTotals, true);

        $dayBuckets = $this->fillBuckets($current, $this->buckets($period['from'], $period['to'], 'day'));
        $peakDate = ['label' => '—', 'value' => 0];
        foreach ($dayBuckets as $bucket) {
            if ($bucket['orders'] > $peakDate['value']) {
                $peakDate = ['label' => $bucket['label'], 'value' => $bucket['orders']];
            }
        }

        $groups = OrderStatus::groups();
        $recentFrom = $period['to']->copy()->subDays(6)->startOfDay();
        $prevFrom = $recentFrom->copy()->subDays(7);
        $recent7 = $current->filter(fn (Order $o): bool => $o->created_at->gte($recentFrom))->count();
        $prev7 = Order::query()
            ->whereBetween('created_at', [$prevFrom, $recentFrom->copy()->subSecond()])
            ->when($status !== 'all', fn ($q) => $q->whereIn('status', $groups[$status]))
            ->when($category !== 'all', fn ($q) => $q->whereHas('items.book.categories', fn ($c) => $c->where('slug', $category)))
            ->count();

        $drivers = DB::table('deliveries as d')
            ->leftJoin('users as u', 'u.id', '=', 'd.driver_id')
            ->whereBetween('d.created_at', [$period['from'], $period['to']])
            ->selectRaw("coalesce(u.name, 'Own fleet') as name, count(*) as assigned, sum(case when d.status = 'delivered' then 1 else 0 end) as delivered")
            ->groupBy('name')
            ->orderByDesc('delivered')
            ->limit(6)
            ->get()
            ->map(fn ($r): array => ['name' => $r->name, 'assigned' => (int) $r->assigned, 'delivered' => (int) $r->delivered])
            ->all();

        return [
            'heatmap' => ['days' => $days, 'hours' => range(0, 23), 'matrix' => $matrix],
            'peakHour' => ['label' => sprintf('%02d:00', $peakHour), 'value' => $hourTotals[$peakHour]],
            'peakDay' => ['label' => $days[$peakDay], 'value' => $dayTotals[$peakDay]],
            'peakDate' => $peakDate,
            'recent7' => $recent7,
            'prev7' => $prev7,
            'recentDelta' => $prev7 > 0 ? round(($recent7 - $prev7) / $prev7 * 100, 1) : null,
            'drivers' => $drivers,
        ];
    }

    /**
     * @param  Collection<int, Order>  $current
     * @return array<string, mixed>
     */
    private function funnel(Collection $current): array
    {
        $groups = OrderStatus::groups();
        $placed = $current->count();
        $paid = $current->where('payment_status', PaymentStatus::Paid->value)->count();
        $dispatched = $current->filter(fn (Order $o): bool => in_array($o->status, array_merge($groups['tr'], $groups['dl']), true))->count();
        $delivered = $current->filter(fn (Order $o): bool => in_array($o->status, $groups['dl'], true))->count();

        return [
            'stages' => ['Placed', 'Paid', 'Dispatched', 'Delivered'],
            'values' => [$placed, $paid, $dispatched, $delivered],
        ];
    }
}
