<?php

namespace App\Actions\Orders;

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
    /**
     * @param  list<array{product_id: int, quantity: int}>  $items
     * @param  array{
     *     street: string, city: string, zip: string
     * }  $shippingAddress
     * @param  array{
     *     street: string|null, city: string|null, zip: string|null
     * }|null  $billingAddress
     */
    public function __invoke(
        User $user, array $items, array $shippingAddress,
        ?array $billingAddress = null,
    ): Order {
        $products = $this->availableProducts($items);

        $order = DB::transaction(function () use (
            $user, $items, $shippingAddress, $billingAddress, $products,
        ) {
            $order = $user->orders()->make([
                'total' => 0,
                'shipping_address' => $shippingAddress,
                'billing_address' => $billingAddress,
            ]);
            $order->changeStatus(OrderStatus::Pending);

            $subtotal = $this->addItems($order, $items, $products);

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
