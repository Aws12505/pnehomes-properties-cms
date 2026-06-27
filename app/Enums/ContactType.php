<?php

namespace App\Enums;

enum ContactType: string
{
    case Tenant = 'tenant';
    case Owner = 'owner';

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $c) => $c->value, self::cases());
    }
}
