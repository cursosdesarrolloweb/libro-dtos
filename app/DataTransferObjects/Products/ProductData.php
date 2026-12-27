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

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'status' => $this->status,
            'available_from' => $this->availableFrom,
            'is_available' => $this->isAvailable,
        ];
    }

    public function formattedPrice(): string
    {
        return Money::format($this->price);
    }
}
