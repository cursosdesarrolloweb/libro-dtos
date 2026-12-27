<?php

namespace App\Services\Tejo;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class TejoCatalog
{
    /** @return list<array<string, mixed>> */
    public function products(): array
    {
        $response = Http::get(config('services.tejo.url'))->throw();

        $validator = Validator::make(
            ['products' => $response->json('products')],
            $this->rules(),
        );

        if ($validator->fails()) {
            throw new RuntimeException(
                'La respuesta de Tejo no es correcta: '
                .$validator->errors()->first()
            );
        }

        return $validator->validated()['products'];
    }

    private function rules(): array
    {
        return [
            'products' => ['list'],
            'products.*.title' => ['required', 'string', 'max:255'],
            'products.*.retail_price' => [
                'required', 'numeric', 'decimal:0,2',
                'between:0.01,100000',
            ],
            'products.*.details' => [
                'nullable', 'string', 'max:5000',
            ],
            'products.*.release_date' => [
                'nullable', 'date_format:Y-m-d\TH:i:sP',
            ],
            'products.*.state' => ['required', 'string'],
        ];
    }
}
