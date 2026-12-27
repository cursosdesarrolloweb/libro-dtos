<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::patch(
    '/products/{product}',
    [ProductController::class, 'update'],
);

Route::patch(
    '/products/{product}/price',
    [ProductController::class, 'updatePrice'],
);
