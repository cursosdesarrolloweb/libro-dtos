<?php

use App\Http\Requests\UpdateProductFieldsRequest;

test('distingue un campo vacío de uno que no llega', function (
    array $fields, array $expected,
) {
    $data = dtoFrom(UpdateProductFieldsRequest::class, $fields);

    expect($data->toArray())->toBe($expected);
})->with([
    'no llega' => [[], []],
    'llega vacía' => [
        ['description' => ''], ['description' => null],
    ],
    'llega con un texto' => [
        ['description' => 'Algodón'],
        ['description' => 'Algodón'],
    ],
]);
