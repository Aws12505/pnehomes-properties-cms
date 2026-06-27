<?php

namespace App\Enums;

enum UnitStatus: string
{
    case Available = 'Available';
    case ComingSoon = 'Coming Soon';

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $c) => $c->value, self::cases());
    }
}
