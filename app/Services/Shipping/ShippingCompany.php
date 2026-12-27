<?php

namespace App\Services\Shipping;

use App\Services\Shipping\DataTransferObjects\ShipmentData;
use Illuminate\Support\Facades\Http;

class ShippingCompany
{
    public function createShipment(ShipmentData $data): string
    {
        return Http::baseUrl(config('services.shipping.url'))
            ->withToken(config('services.shipping.token'))
            ->post('/shipments', $data->toArray())
            ->throw()
            ->json('tracking_number');
    }
}
