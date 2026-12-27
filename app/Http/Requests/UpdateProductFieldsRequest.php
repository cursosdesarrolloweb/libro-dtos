<?php

namespace App\Http\Requests;

use App\DataTransferObjects\Products\ProductFieldsData;
use App\Enums\Missing;
use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductFieldsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'price' => [
                'sometimes', 'required', 'integer',
                'between:1,10000000',
            ],
            'description' => [
                'sometimes', 'nullable', 'string', 'max:5000',
            ],
            'status' => [
                'sometimes', 'required',
                Rule::enum(ProductStatus::class),
            ],
        ];
    }

    public function toDto(): ProductFieldsData
    {
        $data = $this->safe();

        return new ProductFieldsData(
            name: $data->input('name', Missing::Value),
            price: $data->has('price')
                ? $data->integer('price')
                : Missing::Value,
            description: $data->input('description', Missing::Value),
            status: $data->has('status')
                ? ProductStatus::from($data->input('status'))
                : Missing::Value,
        );
    }
}
