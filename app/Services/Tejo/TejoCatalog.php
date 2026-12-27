<?php

namespace App\Services\Tejo;

use App\DataTransferObjects\Products\ProductData;
use App\Enums\ProductStatus;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;

class TejoCatalog
{
    /** @return list<ProductData> */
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

        return array_map(
            $this->toDto(...), $validator->validated()['products'],
        );
    }

    private function toDto(array $product): ProductData
    {
        $status = TejoStatus::tryFrom($product['state']);

        if ($status === null) {
            Log::warning(
                "Estado de Tejo sin convertir: {$product['state']}"
            );
        }

        return new ProductData(
            name: Str::ucfirst(Str::lower($product['title'])),
            price: (int) round($product['retail_price'] * 100),
            description: $product['details'] ?? null,
            status: $status?->toProductStatus()
                ?? ProductStatus::Draft,
            availableFrom: CarbonImmutable::make(
                $product['release_date'] ?? null,
            )?->setTimezone(config('app.timezone')),
        );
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
