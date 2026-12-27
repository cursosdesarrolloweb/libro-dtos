<?php

namespace App\Console\Commands;

use App\Actions\Products\CreateProductAction;
use App\DataTransferObjects\Products\ProductData;
use App\Services\Tejo\TejoCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportProducts extends Command
{
    protected $signature = 'products:import';

    protected $description = 'Importa los productos nuevos del proveedor Tejo';

    public function handle(
        TejoCatalog $catalog, CreateProductAction $createProduct,
    ): int {
        $products = $catalog->products();

        foreach ($products as $product) {
            $createProduct(new ProductData(
                name: Str::ucfirst(Str::lower($product['title'])),
                price: (int) round($product['retail_price'] * 100),
                description: $product['details'],
            ));
        }

        $this->info('Productos importados: '.count($products));

        return self::SUCCESS;
    }
}
