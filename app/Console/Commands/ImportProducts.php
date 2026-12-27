<?php

namespace App\Console\Commands;

use App\Actions\Products\CreateProductAction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportProducts extends Command
{
    protected $signature = 'products:import';

    protected $description = 'Importa los productos nuevos del proveedor Tejo';

    public function handle(CreateProductAction $createProduct): int
    {
        $products = Http::get(config('services.tejo.url'))
            ->json('products');

        foreach ($products as $product) {
            $createProduct([
                'name' => Str::ucfirst(Str::lower($product['title'])),
                'description' => $product['details'],
                'price' => $product['retail_price'],
            ]);
        }

        $this->info('Productos importados: '.count($products));

        return self::SUCCESS;
    }
}
