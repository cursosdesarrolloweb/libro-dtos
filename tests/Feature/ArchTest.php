<?php

test('los DTOs son final y readonly', function (
    string $namespace,
) {
    expect($namespace)
        ->classes()
        ->toBeFinal()
        ->toBeReadonly();
})->with([
    'App\DataTransferObjects',
    'App\Services\Shipping\DataTransferObjects',
]);
