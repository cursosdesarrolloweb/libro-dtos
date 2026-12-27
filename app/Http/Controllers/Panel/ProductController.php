<?php

namespace App\Http\Controllers\Panel;

use App\Actions\Products\CreateProductAction;
use App\Actions\Products\UpdateProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('panel.products.index', [
            'products' => Product::latest('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('panel.products.form', ['product' => new Product]);
    }

    public function edit(Product $product): View
    {
        return view('panel.products.form', ['product' => $product]);
    }

    public function store(
        StoreProductRequest $request,
        CreateProductAction $createProduct,
    ): RedirectResponse {
        $createProduct($request->validated());

        return redirect()->route('panel.products.index')
            ->with('status', 'Hemos creado el producto.');
    }

    public function update(
        StoreProductRequest $request,
        Product $product,
        UpdateProductAction $updateProduct,
    ): RedirectResponse {
        $updateProduct($product, $request->validated());

        return redirect()->route('panel.products.index')
            ->with('status', 'Hemos guardado los cambios.');
    }
}
