<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'purchase_price',
        'selling_price',
        'status',
        'is_featured',
        'weight',
        'meta_title',
        'meta_description',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'integer',
            'selling_price' => 'integer',
            'is_featured' => 'boolean',
            'weight' => 'decimal:3',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_primary', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function promotion(): HasOne
    {
        return $this->hasOne(ProductPromotion::class);
    }

    public function activePromotion(): ?ProductPromotion
    {
        $promotion = $this->relationLoaded('promotion')
            ? $this->getRelation('promotion')
            : $this->promotion()->first();

        return $promotion && $promotion->isCurrentlyActive()
            ? $promotion
            : null;
    }

    public function getDiscountAmountAttribute(): int
    {
        $promotion = $this->activePromotion();

        if (!$promotion) {
            return 0;
        }

        $price = (int) $this->selling_price;

        if ($price <= 1) {
            return 0;
        }

        if ($promotion->discount_type === 'percentage') {
            return min(
                $price - 1,
                (int) floor($price * $promotion->discount_value / 100)
            );
        }

        return min($price - 1, $promotion->discount_value);
    }

    public function getDiscountedPriceAttribute(): int
    {
        return max(
            0,
            (int) $this->selling_price - $this->discount_amount
        );
    }

    public function getHasActivePromotionAttribute(): bool
    {
        return $this->activePromotion() !== null;
    }

    public function technicalAttributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
