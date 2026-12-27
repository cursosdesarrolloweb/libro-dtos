<?php

namespace App\Actions\Products;

use App\DataTransferObjects\Products\ProductData;
use App\Mail\ProductCreatedMail;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;

class CreateProductAction
{
    public function __invoke(ProductData $data): Product
    {
        $product = Product::create($data->toArray());

        Mail::to('catalogo@example.com')
            ->queue(new ProductCreatedMail($data));

        return $product;
    }
}
