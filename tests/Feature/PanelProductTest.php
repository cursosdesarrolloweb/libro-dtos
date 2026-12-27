<?php

use App\Models\User;

test('el panel guarda un producto', function () {
    User::factory()->create();

    $this->post('/panel/products', [
        'name' => 'Camiseta azul',
        'price' => '20',
        'description' => '',
        'status' => 'published',
        'available_from' => '',
        'is_available' => '1',
    ])->assertRedirect('/panel/products');

    $this->assertDatabaseHas('products', [
        'name' => 'Camiseta azul',
        'price' => 2000,
        'status' => 'published',
        'is_available' => true,
    ]);
});
