<?php

namespace App\Actions\Products;

use App\DataTransferObjects\Products\ProductFieldsData;
use App\Enums\Missing;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class UpdateProductFieldsAction
{
    public function __invoke(
        Product $product, ProductFieldsData $data,
    ): void {
        $product->update($data->toArray());

        if ($data->price !== Missing::Value) {
            Log::info("Producto {$product->id}: {$data->price} céntimos");
        }
    }
}
