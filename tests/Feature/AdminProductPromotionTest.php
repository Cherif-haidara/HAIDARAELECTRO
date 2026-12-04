<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPromotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductPromotionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Téléphones de test',
            'slug' => 'telephones-promotion-test',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin);
    }

    private function productData(array $overrides = []): array
    {
        return array_merge([
            'category_id' => $this->category->id,
            'name' => 'Smartphone Promotion Test',
            'sku' => 'PROMO-TEST-001',
            'selling_price' => 100000,
            'status' => 'draft',
        ], $overrides);
    }

    public function test_admin_can_create_product_with_percentage_promotion(): void
    {
        $response = $this->post(
            route('admin.products.store'),
            $this->productData([
                'promotion_enabled' => '1',
                'discount_type' => 'percentage',
                'discount_value' => 15,
            ])
        );

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'PROMO-TEST-001')->firstOrFail();

        $this->assertDatabaseHas('product_promotions', [
            'product_id' => $product->id,
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_existing_promotion(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Smartphone à modifier',
            'slug' => 'smartphone-a-modifier',
            'sku' => 'PROMO-TEST-002',
            'selling_price' => 100000,
            'status' => 'draft',
        ]);

        $promotion = ProductPromotion::create([
            'product_id' => $product->id,
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'is_active' => true,
        ]);

        $response = $this->put(
            route('admin.products.update', $product),
            $this->productData([
                'name' => 'Smartphone à modifier',
                'sku' => 'PROMO-TEST-002',
                'promotion_enabled' => '1',
                'discount_type' => 'fixed_amount',
                'discount_value' => 12000,
            ])
        );

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('product_promotions', [
            'id' => $promotion->id,
            'product_id' => $product->id,
            'discount_type' => 'fixed_amount',
            'discount_value' => 12000,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_disable_promotion_without_deleting_it(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Smartphone à désactiver',
            'slug' => 'smartphone-a-desactiver',
            'sku' => 'PROMO-TEST-003',
            'selling_price' => 100000,
            'status' => 'draft',
        ]);

        $promotion = ProductPromotion::create([
            'product_id' => $product->id,
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'is_active' => true,
        ]);

        $response = $this->put(
            route('admin.products.update', $product),
            $this->productData([
                'name' => 'Smartphone à désactiver',
                'sku' => 'PROMO-TEST-003',
            ])
        );

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('product_promotions', [
            'id' => $promotion->id,
            'product_id' => $product->id,
            'discount_value' => 20,
            'is_active' => false,
        ]);
    }

    public function test_admin_cannot_create_promotion_with_fixed_discount_equal_to_price(): void
    {
        $response = $this->from(route('admin.products.create'))
            ->post(
                route('admin.products.store'),
                $this->productData([
                    'promotion_enabled' => '1',
                    'discount_type' => 'fixed_amount',
                    'discount_value' => 100000,
                ])
            );

        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors('discount_value');

        $this->assertDatabaseMissing('products', [
            'sku' => 'PROMO-TEST-001',
        ]);
    }

    public function test_admin_cannot_create_promotion_with_discount_of_100_percent(): void
    {
        $response = $this->from(route('admin.products.create'))
            ->post(
                route('admin.products.store'),
                $this->productData([
                    'promotion_enabled' => '1',
                    'discount_type' => 'percentage',
                    'discount_value' => 100,
                ])
            );

        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors('discount_value');

        $this->assertDatabaseMissing('products', [
            'sku' => 'PROMO-TEST-001',
        ]);
    }

    public function test_admin_cannot_create_promotion_with_end_date_before_start_date(): void
    {
        $response = $this->from(route('admin.products.create'))
            ->post(
                route('admin.products.store'),
                $this->productData([
                    'promotion_enabled' => '1',
                    'discount_type' => 'percentage',
                    'discount_value' => 15,
                    'starts_at' => '2026-12-10T10:00',
                    'ends_at' => '2026-12-09T10:00',
                ])
            );

        $response->assertRedirect(route('admin.products.create'));
        $response->assertSessionHasErrors('ends_at');

        $this->assertDatabaseMissing('products', [
            'sku' => 'PROMO-TEST-001',
        ]);
    }
}
