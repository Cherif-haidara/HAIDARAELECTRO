<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = [
        'order_id',
        'warehouse_id',
        'delivery_number',
        'carrier',
        'tracking_number',
        'delivery_method',
        'recipient_name',
        'recipient_phone',
        'address_line1',
        'address_line2',
        'city',
        'region',
        'postal_code',
        'country',
        'delivery_fee',
        'status',
        'notes',
        'failure_reason',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'integer',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }
}
