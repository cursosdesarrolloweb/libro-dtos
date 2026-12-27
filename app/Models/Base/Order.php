<?php

namespace App\Models\Base;

use App\Casts\AddressCast;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'status', 'total', 'shipping_address',
        'billing_address', 'tracking_number', 'shipped_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'shipping_address' => AddressCast::class,
            'billing_address' => AddressCast::class,
            'shipped_at' => 'datetime',
            'status_changed_at' => 'datetime',
        ];
    }
}
