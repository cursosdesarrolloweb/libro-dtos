<?php

namespace App\DataTransferObjects\Products;

use App\Enums\Missing;
use App\Enums\ProductStatus;

final readonly class ProductFieldsData
{
    public function __construct(
        public string|Missing $name = Missing::Value,
        public int|Missing $price = Missing::Value,
        public string|Missing|null $description = Missing::Value,
        public ProductStatus|Missing $status = Missing::Value,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'status' => $this->status,
        ], fn (mixed $value) => $value !== Missing::Value);
    }
}
