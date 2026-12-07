<?php

namespace App\Enums;

/**
 * Payment lifecycle statuses and their analytics bucket groupings.
 */
enum PaymentStatus: string
{
    case Pending = 'pending';
    case Initiated = 'initiated';
    case AwaitingConfirmation = 'awaiting_confirmation';
    case Paid = 'paid';
    case PartiallyPaid = 'partially_paid';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';
    case PartiallyRefunded = 'partially_refunded';

    /**
     * Map analytics payment buckets to their underlying status strings.
     *
     * @return array<string, list<string>>
     */
    public static function groups(): array
    {
        return [
            'paid' => [self::Paid->value],
            'pending' => [self::Pending->value, self::Initiated->value, self::AwaitingConfirmation->value],
            'failed' => [self::Failed->value, self::Cancelled->value],
            'refunded' => [self::Refunded->value, self::PartiallyRefunded->value],
        ];
    }
}
