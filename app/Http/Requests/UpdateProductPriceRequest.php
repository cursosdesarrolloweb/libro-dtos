<?php

namespace App\Http\Requests;

use App\DataTransferObjects\Products\ProductPriceData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductPriceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'price' => ['required', 'integer', 'between:1,10000000'],
        ];
    }

    public function toDto(): ProductPriceData
    {
        return new ProductPriceData(
            price: $this->safe()->integer('price'),
        );
    }
}
