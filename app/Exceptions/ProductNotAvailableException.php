<?php

namespace App\Exceptions;

use App\Models\Product;
use RuntimeException;

class ProductNotAvailableException extends RuntimeException
{
    public function __construct(public readonly Product $product)
    {
        parent::__construct(
            "El producto {$product->name} no está disponible."
        );
    }
}
