<?php

namespace App\Http\Requests;

use App\DataTransferObjects\Orders\AddressData;
use App\DataTransferObjects\Orders\OrderLineData;
use App\DataTransferObjects\Orders\PlaceOrderData;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'items' => 'required|array',
            'items.*.product_id' => [
                'required', 'integer', 'exists:products,id',
            ],
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'shipping_address.street' => 'required|string|max:255',
            'shipping_address.city' => 'required|string|max:255',
            'shipping_address.zip' => 'required|string|max:10',
            'billing_address.street' => [
                'nullable', 'string', 'max:255',
                'required_with:billing_address.city,billing_address.zip',
            ],
            'billing_address.city' => [
                'nullable', 'string', 'max:255',
                'required_with:billing_address.street,billing_address.zip',
            ],
            'billing_address.zip' => [
                'nullable', 'string', 'max:10',
                'required_with:billing_address.street,billing_address.city',
            ],
        ];
    }

    public function toDto(): PlaceOrderData
    {
        $data = $this->safe();

        return new PlaceOrderData(
            items: array_values(array_map(
                fn (array $item) => new OrderLineData(
                    productId: (int) $item['product_id'],
                    quantity: (int) $item['quantity'],
                ),
                $data->input('items'),
            )),
            shippingAddress: AddressData::fromArray(
                $data->input('shipping_address'),
            ),
            billingAddress: $data->filled('billing_address.street')
                ? AddressData::fromArray($data->input('billing_address'))
                : null,
        );
    }
}
