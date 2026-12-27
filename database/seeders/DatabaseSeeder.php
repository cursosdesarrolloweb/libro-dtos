<?php

namespace Database\Seeders;

use App\DataTransferObjects\Orders\AddressData;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([1, 2, 3] as $number) {
            User::factory()->create(['name' => "Cliente {$number}", 'email' => "cliente{$number}@example.com"]);
        }

        Product::create(['name' => 'Camiseta azul', 'price' => 1999, 'description' => 'Algodón orgánico', 'status' => 'published', 'is_available' => true]);
        Product::create(['name' => 'Taza', 'price' => 950, 'description' => 'Cerámica, 30 cl', 'status' => 'published', 'is_available' => true]);
        Product::create(['name' => 'Sudadera', 'price' => 4500, 'description' => 'Con capucha', 'status' => 'published', 'is_available' => true]);
        Product::create(['name' => 'Gorra', 'price' => 1500, 'status' => 'published', 'is_available' => false]);

        // cliente, estado, producto, cantidad, días desde el último cambio, seguimiento
        $orders = [
            [1, 'paid', 3, 2, 1, null],
            [1, 'pending', 1, 1, 2, null],
            [1, 'shipped', 2, 2, 6, 'ES-1003'],
            [2, 'paid', 1, 3, 1, null],
            [3, 'cancelled', 4, 1, 9, null],
        ];

        foreach ($orders as $order) {
            $this->order(...$order);
        }
    }

    private function order(int $userId, string $status, int $productId, int $quantity, int $days, ?string $trackingNumber): void
    {
        $date = now()->subDays($days);
        $product = Product::findOrFail($productId);
        $subtotal = $product->price * $quantity;
        $total = $subtotal < 5000 ? $subtotal + 499 : $subtotal;

        $order = User::findOrFail($userId)->orders()->forceCreate([
            'status' => $status,
            'total' => $total,
            'shipping_address' => new AddressData(
                street: 'Calle Mayor, 1', city: 'Cádiz', zip: '11001',
            ),
            'billing_address' => $productId === 3 ? new AddressData(
                street: 'Avenida del Puerto, 8', city: 'Cádiz', zip: '11006',
            ) : null,
            'tracking_number' => $trackingNumber,
            'status_changed_at' => $date,
            'shipped_at' => $trackingNumber ? $date : null,
            'created_at' => $date,
            'updated_at' => $date,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $quantity,
            'unit_price' => $product->price,
        ]);
    }
}
