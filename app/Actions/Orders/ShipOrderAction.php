<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderStatusException;
use App\Mail\OrderShippedMail;
use App\Models\Order;
use App\Services\Shipping\DataTransferObjects\ShipmentData;
use App\Services\Shipping\ShippingCompany;
use Illuminate\Support\Facades\Mail;

class ShipOrderAction
{
    public function __construct(
        private ShippingCompany $shipping,
    ) {}

    public function __invoke(Order $order): void
    {
        if (! $order->canBeShipped()) {
            throw new InvalidOrderStatusException(
                'Solo se puede enviar un pedido pagado.'
            );
        }

        $trackingNumber = $this->shipping->createShipment(
            ShipmentData::fromOrder($order),
        );

        $order->fill([
            'tracking_number' => $trackingNumber,
            'shipped_at' => now(),
        ]);
        $order->changeStatus(OrderStatus::Shipped);

        Mail::to($order->user)->queue(
            (new OrderShippedMail($order))->afterCommit()
        );
    }
}
