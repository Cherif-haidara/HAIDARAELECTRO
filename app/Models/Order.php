<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'warehouse_id',
        'status',
        'payment_status',
        'customer_name',
        'customer_email',
        'customer_phone',
        'recipient_name',
        'shipping_address_line1',
        'shipping_address_line2',
        'shipping_city',
        'shipping_region',
        'shipping_postal_code',
        'shipping_country',
        'delivery_method',
        'currency',
        'items_subtotal',
        'discount_total',
        'shipping_fee',
        'grand_total',
        'amount_paid',
        'amount_refunded',
        'customer_note',
        'admin_note',
        'placed_at',
        'confirmed_at',
        'cancelled_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'items_subtotal' => 'integer',
            'discount_total' => 'integer',
            'shipping_fee' => 'integer',
            'grand_total' => 'integer',
            'amount_paid' => 'integer',
            'amount_refunded' => 'integer',
            'placed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }
}
