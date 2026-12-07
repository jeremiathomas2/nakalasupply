<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Inventory\ReceiveStockAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveStockRequest;
use Illuminate\Http\JsonResponse;

class InventoryController extends Controller
{
    public function __construct(private readonly ReceiveStockAction $receiveStock) {}

    /**
     * Record a manual warehouse stock receipt from the admin quick-action modal.
     */
    public function receive(ReceiveStockRequest $request): JsonResponse
    {
        $inventory = $this->receiveStock->handle($request->validated(), $request->user());

        return response()->json([
            'message' => 'received',
            'inventory' => [
                'id' => $inventory->id,
                'book' => $inventory->book?->title,
                'sku' => $inventory->book?->sku,
                'warehouse' => $inventory->warehouse?->code,
                'onHand' => (int) $inventory->on_hand,
            ],
        ]);
    }
}
