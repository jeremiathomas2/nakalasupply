<?php

namespace App\Enums;

/**
 * Order lifecycle statuses and their canonical dashboard bucket groupings.
 */
enum OrderStatus: string
{
    case AwaitingPayment = 'awaiting_payment';
    case PendingPayment = 'pending_payment';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Picking = 'picking';
    case Picked = 'picked';
    case Packing = 'packing';
    case Packed = 'packed';
    case ReadyForDispatch = 'ready_for_dispatch';
    case AssignedToCourier = 'assigned_to_courier';
    case Dispatched = 'dispatched';
    case InTransit = 'in_transit';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case DeliveryFailed = 'delivery_failed';
    case Cancelled = 'cancelled';
    case ReturnRequested = 'return_requested';
    case Returned = 'returned';
    case Refunded = 'refunded';

    /**
     * Map dashboard group keys to their underlying order status strings.
     *
     * @return array<string, list<string>>
     */
    public static function groups(): array
    {
        return [
            'aw' => [self::AwaitingPayment->value, self::PendingPayment->value],
            'pr' => [self::Confirmed->value, self::Processing->value, self::Picking->value, self::Picked->value],
            'pk' => [self::Packing->value, self::Packed->value, self::ReadyForDispatch->value],
            'tr' => [self::AssignedToCourier->value, self::Dispatched->value, self::InTransit->value, self::OutForDelivery->value],
            'dl' => [self::Delivered->value, self::Completed->value],
            'cx' => [self::Cancelled->value, self::ReturnRequested->value, self::Returned->value, self::Refunded->value],
            'fl' => [self::DeliveryFailed->value],
        ];
    }

    /**
     * Resolve the dashboard group key for a raw status string.
     */
    public static function groupKey(string $status): string
    {
        foreach (self::groups() as $key => $states) {
            if (in_array($status, $states, true)) {
                return $key;
            }
        }

        return 'aw';
    }
}
