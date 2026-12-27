<?php

use App\Enums\ProductStatus;
use App\Services\Tejo\TejoCatalog;
use Illuminate\Support\Facades\Http;

test('convierte los datos de Tejo', function () {
    Http::fake(['tejo.test/*' => Http::response(['products' => [[
        'title' => 'PARAGUAS NEGRO',
        'retail_price' => '19.99',
        'release_date' => '2030-07-01T10:00:00+02:00',
        'state' => 'active',
    ]]])]);

    [$product] = app(TejoCatalog::class)->products();

    expect($product->price)->toBe(1999)
        ->and($product->status)->toBe(ProductStatus::Published)
        ->and($product->availableFrom->toDateTimeString())
        ->toBe('2030-07-01 08:00:00');
});

test('no acepta un producto sin título', function () {
    Http::fake(['tejo.test/*' => Http::response(['products' => [
        ['retail_price' => '19.99', 'state' => 'active'],
    ]])]);

    expect(fn () => app(TejoCatalog::class)->products())
        ->toThrow('La respuesta de Tejo no es correcta');
});
