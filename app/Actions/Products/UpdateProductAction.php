<?php

namespace App\Actions\Products;

use App\Models\Product;

class UpdateProductAction
{
    public function __invoke(Product $product, array $data): void
    {
        $product->update([
            'name' => $data['name'],
            'price' => (int) (($data['price'] ?? 0) * 100),
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'draft',
            'available_from' => $data['available_from'] ?? null,
            'is_available' => $data['is_available'] ?? false,
        ]);
    }
}
