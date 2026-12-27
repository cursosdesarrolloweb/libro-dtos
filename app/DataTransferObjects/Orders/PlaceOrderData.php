<?php

namespace App\DataTransferObjects\Orders;

final readonly class PlaceOrderData
{
    /** @param  list<OrderLineData>  $items */
    public function __construct(
        public array $items,
        public AddressData $shippingAddress,
        public ?AddressData $billingAddress = null,
    ) {}
}
