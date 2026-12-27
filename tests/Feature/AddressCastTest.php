<?php

use App\DataTransferObjects\Orders\AddressData;
use App\Models\Order;

beforeEach(function () {
    $this->order = (new Order)->setRawAttributes([
        'shipping_address' => '{"zip": "8001", '
            .'"city": "Barcelona", "street": "Calle Mayor, 4"}',
    ], sync: true);
});

test('leer la dirección no cambia el pedido', function () {
    expect($this->order->shipping_address->zip)->toBe('8001')
        ->and($this->order->isDirty())->toBeFalse();
});

test('corregir el código postal sí lo cambia', function () {
    $this->order->shipping_address = new AddressData(
        street: 'Calle Mayor, 4', city: 'Barcelona', zip: '08001',
    );

    expect($this->order->isDirty('shipping_address'))->toBeTrue();
});
