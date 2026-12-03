<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\ProductPromotion;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ProductPromotionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-03 12:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function makeProduct(
        array $promotionAttributes = [],
        int $price = 100000
    ): Product {
        $product = Product::make([
            'selling_price' => $price,
        ]);

        $promotion = empty($promotionAttributes)
            ? null
            : ProductPromotion::make(array_merge([
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'is_active' => true,
                'starts_at' => null,
                'ends_at' => null,
            ], $promotionAttributes));

        $product->setRelation('promotion', $promotion);

        return $product;
    }

    public function test_percentage_discount_is_calculated_correctly(): void
    {
        $product = $this->makeProduct([
            'discount_type' => 'percentage',
            'discount_value' => 15,
        ]);

        $this->assertSame(15000, $product->discount_amount);
        $this->assertSame(85000, $product->discounted_price);
        $this->assertTrue($product->has_active_promotion);
    }

    public function test_fixed_discount_is_calculated_correctly(): void
    {
        $product = $this->makeProduct([
            'discount_type' => 'fixed_amount',
            'discount_value' => 12000,
        ]);

        $this->assertSame(12000, $product->discount_amount);
        $this->assertSame(88000, $product->discounted_price);
    }

    public function test_inactive_promotion_is_not_applied(): void
    {
        $product = $this->makeProduct([
            'discount_value' => 20,
            'is_active' => false,
        ]);

        $this->assertSame(0, $product->discount_amount);
        $this->assertSame(100000, $product->discounted_price);
        $this->assertFalse($product->has_active_promotion);
    }

    public function test_future_promotion_is_not_applied(): void
    {
        $product = $this->makeProduct([
            'discount_value' => 20,
            'starts_at' => now()->addDay(),
        ]);

        $this->assertSame(0, $product->discount_amount);
        $this->assertFalse($product->has_active_promotion);
    }

    public function test_expired_promotion_is_not_applied(): void
    {
        $product = $this->makeProduct([
            'discount_value' => 20,
            'ends_at' => now()->subDay(),
        ]);

        $this->assertSame(0, $product->discount_amount);
        $this->assertFalse($product->has_active_promotion);
    }

    public function test_discount_never_reduces_price_to_zero(): void
    {
        $product = $this->makeProduct([
            'discount_type' => 'fixed_amount',
            'discount_value' => 200000,
        ]);

        $this->assertSame(99999, $product->discount_amount);
        $this->assertSame(1, $product->discounted_price);
    }

    public function test_product_without_promotion_keeps_normal_price(): void
    {
        $product = $this->makeProduct();

        $this->assertSame(0, $product->discount_amount);
        $this->assertSame(100000, $product->discounted_price);
        $this->assertFalse($product->has_active_promotion);
    }
}
