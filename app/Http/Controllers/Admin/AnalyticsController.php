<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnalyticsController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics) {}

    /**
     * Return the aggregated analytics payload for the requested filters.
     *
     * Filters are validated up front; the heavy lifting (and all access
     * control) is delegated to the route middleware and the service.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'range' => ['nullable', 'string', Rule::in(AnalyticsService::RANGES)],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'status' => ['nullable', 'string', Rule::in(array_merge(['all'], array_keys(Order::STATUS_GROUPS)))],
            'category' => ['nullable', 'string', 'max:80'],
            'granularity' => ['nullable', 'string', Rule::in(AnalyticsService::GRANULARITIES)],
            'compare' => ['nullable', 'boolean'],
        ]);

        return response()->json($this->analytics->payload($validated));
    }
}
