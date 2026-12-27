<?php

namespace App\Actions\Products;

use App\Mail\ProductCreatedMail;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;

class CreateProductAction
{
    public function __invoke(array $data): Product
    {
        $product = Product::create([
            'name' => $data['name'],
            'price' => (int) (($data['price'] ?? 0) * 100),
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'draft',
            'available_from' => $data['available_from'] ?? null,
            'is_available' => $data['is_available'] ?? false,
        ]);

        Mail::to('catalogo@example.com')
            ->queue(new ProductCreatedMail($data));

        return $product;
    }
}
