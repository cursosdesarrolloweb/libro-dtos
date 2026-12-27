<?php

namespace App\DataTransferObjects\Products;

use App\Enums\ProductStatus;
use App\Support\Money;
use Carbon\CarbonImmutable;

final readonly class ProductData
{
    public function __construct(
        public string $name,
        public int $price,
        public ?string $description = null,
        public ProductStatus $status = ProductStatus::Draft,
        public ?CarbonImmutable $availableFrom = null,
        public bool $isAvailable = false,
    ) {}

    public function formattedPrice(): string
    {
        return Money::format($this->price);
    }
}
