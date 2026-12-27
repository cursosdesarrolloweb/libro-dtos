<?php

namespace App\Services\Shipping\DataTransferObjects;

use App\DataTransferObjects\Orders\AddressData;
use App\Models\Order;

final readonly class ShipmentData
{
    public function __construct(
        public string $reference,
        public string $recipient,
        public AddressData $address,
        public int $units,
    ) {}

    public static function fromOrder(Order $order): self
    {
        return new self(
            reference: "P-{$order->id}",
            recipient: $order->user->name,
            address: $order->shipping_address,
            units: (int) $order->items->sum('quantity'),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'reference' => $this->reference,
            'recipient' => $this->recipient,
            'address' => $this->address->street,
            'city' => $this->address->city,
            'postal_code' => $this->address->zip,
            'units' => $this->units,
        ];
    }
}
