<?php

namespace App\Actions\Orders;

use App\DataTransferObjects\Orders\AddressData;
use App\DataTransferObjects\Orders\OrderLineData;
use App\DataTransferObjects\Orders\PlaceOrderData;
use App\Models\Order;
use App\Models\OrderItem;

class RepeatOrderAction
{
    public function __construct(
        private PlaceOrderAction $placeOrder,
    ) {}

    public function __invoke(Order $order): Order
    {
        $items = $order->items->map(
            fn (OrderItem $item) => new OrderLineData(
                productId: $item->product_id,
                quantity: $item->quantity,
            ),
        )->values()->all();

        return ($this->placeOrder)($order->user, new PlaceOrderData(
            items: $items,
            shippingAddress: AddressData::fromArray(
                $order->shipping_address,
            ),
            billingAddress: $order->billing_address
                ? AddressData::fromArray($order->billing_address)
                : null,
        ));
    }
}
