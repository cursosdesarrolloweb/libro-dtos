<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

/** Responde en lugar de la API del proveedor Tejo. La opción TEJO_FAKE del archivo .env elige la respuesta. */
class FakeTejo
{
    public static function register(): void
    {
        Http::fake([
            config('services.tejo.url') => fn () => Http::response(self::body()),
        ]);
    }

    private static function body(): array|string
    {
        $products = [
            [
                'title' => 'PARAGUAS NEGRO',
                'retail_price' => '19.99',
                'details' => 'Plegable',
                'release_date' => '2030-07-01T10:00:00+02:00',
                'state' => 'active',
            ],
            [
                'title' => 'MOCHILA GRIS',
                'retail_price' => '34.90',
                'details' => 'De algodón',
                'release_date' => null,
                'state' => 'active',
            ],
            [
                'title' => 'CALCETINES DE LANA',
                'retail_price' => '12.50',
                'details' => null,
                'release_date' => null,
                'state' => 'hidden',
            ],
        ];

        return match (config('services.tejo.fake')) {
            'maintenance' => '<h1>Estamos en mantenimiento</h1>',
            'incomplete' => ['products' => [$products[0], Arr::except($products[1], 'title'), $products[2]]],
            'preorder' => ['products' => [$products[0], [...$products[1], 'state' => 'preorder'], $products[2]]],
            default => ['products' => $products],
        };
    }
}
