<?php

namespace App\Actions\Orders;

use App\Models\Order;
use App\Models\OrderItem;

class RepeatOrderAction
{
    public function __construct(
        private PlaceOrderAction $placeOrder,
    ) {}

    public function __invoke(Order $order): Order
    {
        $items = $order->items->map(fn (OrderItem $item) => [
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
        ])->all();

        return ($this->placeOrder)(
            $order->user, $items, $order->shipping_address,
        );
    }
}
