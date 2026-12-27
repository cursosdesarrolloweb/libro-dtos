<?php

namespace App\Actions\Products;

use App\DataTransferObjects\Products\ProductPriceData;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class UpdateProductPriceAction
{
    public function __invoke(
        Product $product, ProductPriceData $data,
    ): void {
        $product->update(['price' => $data->price]);

        Log::info("Producto {$product->id}: {$data->price} céntimos");
    }
}
