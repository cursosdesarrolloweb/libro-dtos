<?php

namespace App\Console\Commands;

use App\Actions\Orders\PlaceOrderAction;
use App\DataTransferObjects\Orders\AddressData;
use App\DataTransferObjects\Orders\OrderLineData;
use App\DataTransferObjects\Orders\PlaceOrderData;
use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ImportOrders extends Command
{
    protected $signature = 'orders:import {file}';

    protected $description = 'Importa los pedidos de un archivo CSV';

    public function handle(PlaceOrderAction $placeOrder): int
    {
        $file = fopen($this->argument('file'), 'r');
        $columns = fgetcsv($file, escape: '');
        $line = 1;

        try {
            DB::transaction(function () use (
                $file, $columns, &$line, $placeOrder,
            ) {
                while ($values = fgetcsv($file, escape: '')) {
                    $line++;
                    $row = array_combine($columns, $values);
                    $this->importRow($row, $placeOrder);
                }
            });
        } catch (Throwable $exception) {
            report($exception);
            $this->error("Fila {$line}: {$exception->getMessage()}");

            return self::FAILURE;
        }

        $this->info('Pedidos importados: '.($line - 1));

        return self::SUCCESS;
    }

    private function importRow(
        array $row, PlaceOrderAction $placeOrder,
    ): Order {
        $data = Validator::make($row, [
            'email' => 'required|email|exists:users,email',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:10',
        ])->validate();

        return $placeOrder(
            User::where('email', $data['email'])->firstOrFail(),
            new PlaceOrderData(
                items: [new OrderLineData(
                    productId: (int) $data['product_id'],
                    quantity: (int) $data['quantity'],
                )],
                shippingAddress: AddressData::fromArray($data),
            ),
        );
    }
}
