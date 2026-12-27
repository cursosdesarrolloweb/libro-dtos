<?php

namespace App\Http\Controllers\Api;

use App\Actions\Products\UpdateProductPriceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProductPriceRequest;
use App\Models\Product;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function updatePrice(
        UpdateProductPriceRequest $request,
        Product $product,
        UpdateProductPriceAction $updatePrice,
    ): Response {
        $updatePrice($product, $request->toDto());

        return response()->noContent();
    }
}
