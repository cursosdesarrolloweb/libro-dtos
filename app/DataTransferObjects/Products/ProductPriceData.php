<?php

namespace App\DataTransferObjects\Products;

final readonly class ProductPriceData
{
    public function __construct(
        public int $price,
    ) {}
}
