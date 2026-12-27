<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => [
                'required', 'numeric', 'decimal:0,2',
                'between:0.01,100000',
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'string'],
            'available_from' => ['nullable', 'date'],
            'is_available' => ['boolean'],
        ];
    }
}
