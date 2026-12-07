<?php

namespace App\Enums;

/**
 * Storefront availability states matching the books table enum.
 */
enum BookAvailability: string
{
    case InStock = 'in_stock';
    case LowStock = 'low_stock';
    case OutOfStock = 'out_of_stock';
    case PreOrder = 'pre_order';
    case ComingSoon = 'coming_soon';
    case Discontinued = 'discontinued';

    /**
     * Return all backed string values.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
