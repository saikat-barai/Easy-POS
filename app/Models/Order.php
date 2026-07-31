<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'order_status',
        'payment_status',
        'total_amount',
        'paid_amount',
    ];

    protected function casts(): array
    {
        return [
            'order_status'   => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'total_amount'   => 'decimal:2',
            'paid_amount'    => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
