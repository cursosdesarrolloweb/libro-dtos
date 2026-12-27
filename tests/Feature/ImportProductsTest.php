<?php

use Illuminate\Support\Facades\Http;

test('el comando guarda los productos de Tejo', function () {
    Http::fake(['tejo.test/*' => Http::response(['products' => [[
        'title' => 'BUFANDA',
        'retail_price' => '20.00',
        'details' => 'De lana',
        'release_date' => null,
        'state' => 'active',
    ]]])]);

    $this->artisan('products:import')->assertSuccessful();

    $this->assertDatabaseHas('products', [
        'name' => 'Bufanda',
        'price' => 2000,
    ]);
});
