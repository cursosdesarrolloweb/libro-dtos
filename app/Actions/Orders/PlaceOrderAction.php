<?php

namespace App\Actions\Orders;

use App\DataTransferObjects\Orders\PlaceOrderData;
use App\Enums\OrderStatus;
use App\Exceptions\ProductNotAvailableException;
use App\Mail\OrderPlacedMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PlaceOrderAction
{
    public function __invoke(User $user, PlaceOrderData $data): Order
    {
        $products = $this->availableProducts($data->items);

        $order = DB::transaction(function () use (
            $user, $data, $products,
        ) {
            $order = $user->orders()->make([
                'total' => 0,
                'shipping_address' => $data->shippingAddress->toArray(),
                'billing_address' => $data->billingAddress?->toArray(),
            ]);
            $order->changeStatus(OrderStatus::Pending);

            $subtotal = $this->addItems(
                $order, $data->items, $products,
            );

            $order->update([
                'total' => $subtotal + $this->shippingCost($subtotal),
            ]);

            return $order;
        });

        Mail::to($user)->queue(
            (new OrderPlacedMail($order))->afterCommit()
        );

        return $order;
    }

    private function availableProducts(array $items): Collection
    {
        $products = Product::findOrFail(
            array_column($items, 'product_id')
        );
        $unavailable = $products->firstWhere('is_available', false);

        if ($unavailable) {
            throw new ProductNotAvailableException($unavailable);
        }

        return $products;
    }

    private function addItems(
        Order $order, array $items, Collection $products,
    ): int {
        $subtotal = 0;

        foreach ($items as $item) {
            $product = $products->find($item['product_id']);

            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
            ]);

            $subtotal += $product->price * $item['quantity'];
        }

        return $subtotal;
    }

    private function shippingCost(int $subtotal): int
    {
        return $subtotal < 5000 ? 499 : 0;
    }
}
