<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Base\Order
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function canBeShipped(): bool
    {
        return $this->status === OrderStatus::Paid;
    }

    public function changeStatus(OrderStatus $status): void
    {
        $this->status = $status;

        if ($this->isDirty('status')) {
            $this->status_changed_at = now();
        }

        $this->save();
    }
}
