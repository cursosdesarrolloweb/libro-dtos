<?php

namespace App\Services\Tejo;

use App\Enums\ProductStatus;

enum TejoStatus: string
{
    case Active = 'active';
    case Hidden = 'hidden';

    public function toProductStatus(): ProductStatus
    {
        return match ($this) {
            self::Active => ProductStatus::Published,
            self::Hidden => ProductStatus::Draft,
        };
    }
}
