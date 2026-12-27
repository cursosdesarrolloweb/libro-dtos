<?php

namespace App\Http\Controllers;

use App\Actions\Orders\PlaceOrderAction;
use App\Actions\Orders\RepeatOrderAction;
use App\Actions\Orders\ShipOrderAction;
use App\Exceptions\ProductNotAvailableException;
use App\Http\Requests\ShipOrderRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', ['orders' => Order::latest('id')->get()]);
    }

    public function show(Order $order): View
    {
        return view('orders.show', ['order' => $order]);
    }

    public function store(
        StoreOrderRequest $request, PlaceOrderAction $placeOrder,
    ): RedirectResponse {
        try {
            $order = $placeOrder(
                $request->user(),
                $request->validated('items'),
                $request->validated('shipping_address'),
                $request->validated('billing_address'),
            );
        } catch (ProductNotAvailableException $exception) {
            return back()->withErrors([
                'items' => "{$exception->product->name} ya no está "
                    .'disponible. Quita el producto para continuar.',
            ]);
        }

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)
            ->with('status', 'Hemos recibido tu pedido.');
    }

    public function ship(
        ShipOrderRequest $request,
        Order $order,
        ShipOrderAction $shipOrder,
    ): RedirectResponse {
        $shipOrder($order, $request->validated('tracking_number'));

        return back()->with('status', 'Hemos enviado el pedido.');
    }

    public function repeat(
        Order $order, RepeatOrderAction $repeatOrder,
    ): RedirectResponse {
        try {
            $newOrder = $repeatOrder($order);
        } catch (ProductNotAvailableException $exception) {
            return back()->withErrors($exception->getMessage());
        }

        return redirect()->route('orders.show', $newOrder)
            ->with('status', 'Revisa los precios antes de pagar.');
    }
}
