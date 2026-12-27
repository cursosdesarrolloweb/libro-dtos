<?php

namespace App\Http\Controllers\Api;

use App\Actions\Products\UpdateProductFieldsAction;
use App\Actions\Products\UpdateProductPriceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProductFieldsRequest;
use App\Http\Requests\UpdateProductPriceRequest;
use App\Models\Product;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function update(
        UpdateProductFieldsRequest $request,
        Product $product,
        UpdateProductFieldsAction $updateFields,
    ): Response {
        $updateFields($product, $request->toDto());

        return response()->noContent();
    }

    public function updatePrice(
        UpdateProductPriceRequest $request,
        Product $product,
        UpdateProductPriceAction $updatePrice,
    ): Response {
        $updatePrice($product, $request->toDto());

        return response()->noContent();
    }
}
