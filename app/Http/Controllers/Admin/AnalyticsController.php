<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnalyticsFilterRequest;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics) {}

    /**
     * Return the aggregated analytics payload for the requested filters.
     */
    public function index(AnalyticsFilterRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $fresh = $request->boolean('_') || $request->has('_');

        return response()->json($this->analytics->payload($filters, $fresh));
    }
}
