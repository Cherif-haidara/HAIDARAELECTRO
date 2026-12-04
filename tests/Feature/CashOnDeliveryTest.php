<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashOnDeliveryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($this->admin);
    }

    private function createOrder(string $status = 'delivered'): array
    {
        $order = Order::create([
            'order_number' => 'COD-TEST-' . uniqid(),
            'status' => $status,
            'payment_status' => 'pending',
            'customer_name' => 'Client COD Test',
            'customer_phone' => '620000000',
            'shipping_address_line1' => 'Quartier de test',
            'shipping_city' => 'Conakry',
            'shipping_country' => 'Guinée',
            'currency' => 'GNF',
            'items_subtotal' => 150000,
            'discount_total' => 25000,
            'shipping_fee' => 0,
            'grand_total' => 125000,
            'amount_paid' => 0,
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'cash_on_delivery',
            'provider' => 'cash_on_delivery',
            'amount' => 125000,
            'currency' => 'GNF',
            'status' => 'pending',
        ]);

        return [$order, $payment];
    }

    public function test_cash_collection_is_rejected_before_delivery(): void
    {
        [$order, $payment] = $this->createOrder('shipped');

        $response = $this->post(
            route('admin.orders.collect-cash', $order->id)
        );

        $response->assertSessionHasErrors('payment');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'amount_paid' => 0,
        ]);

        $this->assertDatabaseCount('payment_transactions', 0);
    }

    public function test_cash_collection_after_delivery_is_recorded_correctly(): void
    {
        [$order, $payment] = $this->createOrder('delivered');

        $response = $this->post(
            route('admin.orders.collect-cash', $order->id),
            [
                'notes' => 'Espèces reçues à la livraison.',
            ]
        );

        $response->assertRedirect(
            route('admin.orders.show', $order->id)
        );

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'amount_paid' => 125000,
        ]);

        $this->assertDatabaseHas('payment_transactions', [
            'payment_id' => $payment->id,
            'type' => 'charge',
            'status' => 'succeeded',
            'amount' => 125000,
            'provider' => 'cash_on_delivery',
            'idempotency_key' => 'COD-COLLECTION-' . $payment->id,
        ]);

        $this->assertSame(1, PaymentTransaction::where(
            'payment_id',
            $payment->id
        )->count());
    }

    public function test_cash_collection_cannot_be_recorded_twice(): void
    {
        [$order, $payment] = $this->createOrder('delivered');

        $this->post(
            route('admin.orders.collect-cash', $order->id)
        )->assertRedirect();

        $secondResponse = $this->post(
            route('admin.orders.collect-cash', $order->id)
        );

        $secondResponse->assertSessionHasErrors('payment');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'amount_paid' => 125000,
        ]);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid',
        ]);

        $this->assertSame(1, PaymentTransaction::where(
            'payment_id',
            $payment->id
        )->count());
    }

    public function test_cash_collection_records_only_the_remaining_balance(): void
    {
        [$order, $payment] = $this->createOrder('delivered');

        // Un acompte de 50 000 GNF a déjà été encaissé.
        $order->amount_paid = 50000;
        $order->payment_status = 'partially_paid';
        $order->save();

        $response = $this->post(
            route('admin.orders.collect-cash', $order->id),
            ['notes' => 'Encaissement du solde à la livraison.']
        );

        $response->assertRedirect(
            route('admin.orders.show', $order->id)
        );

        // Le solde restant est de 75 000 GNF.
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'amount_paid' => 125000,
        ]);

        $this->assertDatabaseHas('payment_transactions', [
            'payment_id' => $payment->id,
            'type' => 'charge',
            'status' => 'succeeded',
            'amount' => 75000,
        ]);

        $this->assertSame(1, PaymentTransaction::where(
            'payment_id',
            $payment->id
        )->count());
    }

}
