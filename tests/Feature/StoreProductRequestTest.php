<?php

use App\Http\Requests\StoreProductRequest;

test('guarda el precio en céntimos', function (
    string $price, int $cents,
) {
    $data = dtoFrom(StoreProductRequest::class, [
        'name' => 'Camiseta azul',
        'price' => $price,
        'status' => 'draft',
    ]);

    expect($data->price)->toBe($cents);
})->with([
    ['19.99', 1999],
    ['20', 2000],
]);

test('pasa la fecha de la hora de Madrid a UTC', function (
    string $date, ?string $expected,
) {
    $data = dtoFrom(StoreProductRequest::class, [
        'name' => 'Camiseta azul',
        'price' => '20',
        'status' => 'draft',
        'available_from' => $date,
    ]);

    expect($data->availableFrom?->toDateTimeString())
        ->toBe($expected);
})->with([
    'en verano' => ['2030-07-01T10:00', '2030-07-01 08:00:00'],
    'en invierno' => ['2030-01-15T10:00', '2030-01-15 09:00:00'],
    'vacía' => ['', null],
]);
