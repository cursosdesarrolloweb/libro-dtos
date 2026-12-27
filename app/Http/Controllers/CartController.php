<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        return view('cart', [
            'cart' => $cart,
            'products' => Product::findMany(array_keys($cart)),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $request->session()->increment("cart.{$product->id}");

        return redirect()->route('cart.show');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $request->session()->forget("cart.{$product->id}");

        return redirect()->route('cart.show');
    }
}
