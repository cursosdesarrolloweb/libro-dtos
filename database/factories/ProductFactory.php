<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Camiseta azul',
            'price' => 1999,
            'status' => 'published',
            'is_available' => true,
        ];
    }
}
