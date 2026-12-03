<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductPromotion;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionalCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_applies_promotion_and_preserves_order_snapshot(): void
    {
        // Création d'une catégorie.
        $category = Category::create([
            'name' => 'Téléphones de test',
            'slug' => 'telephones-test',
            'is_active' => true,
        ]);

        // Création de l'entrepôt principal.
        $warehouse = Warehouse::create([
            'name' => 'Entrepôt de test',
            'code' => 'TEST-MAIN',
            'country' => 'Guinée',
            'is_main' => true,
            'is_active' => true,
        ]);

        // Création d'un produit vendu à 100 000 GNF.
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Smartphone de test',
            'slug' => 'smartphone-test',
            'sku' => 'TEST-PROMO-001',
            'purchase_price' => 70000,
            'selling_price' => 100000,
            'status' => 'published',
            'published_at' => now(),
        ]);

        // Promotion de 15 %.
        $promotion = ProductPromotion::create([
            'product_id' => $product->id,
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'is_active' => true,
        ]);

        // Stock disponible : 10 unités.
        $inventory = Inventory::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity_on_hand' => 10,
            'quantity_reserved' => 0,
        ]);

        // Deux unités dans le panier.
        $response = $this
            ->withSession([
                'cart' => [
                    $product->id => 2,
                ],
            ])
            ->post(route('store.checkout.store'), [
                'customer_name' => 'Client Test',
                'customer_email' => 'client-test@example.com',
                'customer_phone' => '620000000',

                'recipient_name' => 'Client Test',
                'recipient_phone' => '620000000',

                'shipping_address_line1' => 'Quartier de test',
                'shipping_city' => 'Conakry',
                'shipping_country' => 'Guinée',

                'payment_method' => 'cash_on_delivery',
            ]);

        // La commande doit être créée.
        $response->assertRedirect();

        $order = Order::with([
            'items',
            'payments',
            'deliveries',
        ])->firstOrFail();

        // Vérification des montants.
        $this->assertSame(200000, $order->items_subtotal);
        $this->assertSame(30000, $order->discount_total);
        $this->assertSame(0, $order->shipping_fee);
        $this->assertSame(170000, $order->grand_total);
        $this->assertSame('GNF', $order->currency);

        // Vérification de la ligne de commande.
        $this->assertCount(1, $order->items);

        $item = $order->items->first();

        $this->assertSame(2, $item->quantity);
        $this->assertSame(100000, $item->unit_price);
        $this->assertSame(200000, $item->line_subtotal);
        $this->assertSame(30000, $item->discount_amount);
        $this->assertSame(170000, $item->line_total);

        // Vérification de l'instantané de la promotion.
        $snapshot = $item->product_options['promotion'];

        $this->assertSame($promotion->id, $snapshot['id']);
        $this->assertSame('percentage', $snapshot['discount_type']);
        $this->assertSame(15, $snapshot['discount_value']);
        $this->assertSame(100000, $snapshot['unit_price_before_discount']);
        $this->assertSame(15000, $snapshot['unit_discount']);
        $this->assertSame(85000, $snapshot['unit_price_after_discount']);

        // Vérification du paiement à la livraison.
        $this->assertCount(1, $order->payments);

        $payment = $order->payments->first();

        $this->assertSame('cash_on_delivery', $payment->payment_method);
        $this->assertSame(170000, $payment->amount);
        $this->assertSame('pending', $payment->status);

        // Vérification de la réservation du stock.
        $inventory->refresh();

        $this->assertSame(10, $inventory->quantity_on_hand);
        $this->assertSame(2, $inventory->quantity_reserved);
        $this->assertSame(8, $inventory->available_quantity);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'type' => 'reservation',
            'quantity' => 2,
            'reference_number' => $order->order_number,
        ]);

        // Vérification de la livraison.
        $this->assertCount(1, $order->deliveries);
        $this->assertSame('pending', $order->deliveries->first()->status);

        // Le panier doit être vidé après la commande.
        $response->assertSessionMissing('cart');

        // Création d'un compte client pour tester le téléchargement PDF.
        $customer = User::factory()->create([
            'is_admin' => false,
        ]);

        // Association de la commande au compte de test.
        $order->user_id = $customer->id;
        $order->save();

        // Génération du document depuis l'espace client.
        $this->actingAs($customer);

        $pdfResponse = $this->get(
            route('store.orders.document', $order->id)
        );

        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith(
            '%PDF',
            $pdfResponse->getContent()
        );
    }
}
