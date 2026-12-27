<?php

namespace App\DataTransferObjects\Products;

use App\Enums\ProductStatus;
use Carbon\CarbonImmutable;

final readonly class ProductData
{
    public function __construct(
        public string $name,
        public int $price,
        public ?string $description,
        public ProductStatus $status,
        public ?CarbonImmutable $availableFrom,
        public bool $isAvailable,
    ) {}
}
