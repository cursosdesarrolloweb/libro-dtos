<?php

namespace App\Console\Commands;

use App\Actions\Products\CreateProductAction;
use App\Services\Tejo\TejoCatalog;
use Illuminate\Console\Command;

class ImportProducts extends Command
{
    protected $signature = 'products:import';

    protected $description = 'Importa los productos nuevos del proveedor Tejo';

    public function handle(
        TejoCatalog $catalog, CreateProductAction $createProduct,
    ): int {
        $products = $catalog->products();

        foreach ($products as $product) {
            $createProduct($product);
        }

        $this->info('Productos importados: '.count($products));

        return self::SUCCESS;
    }
}
