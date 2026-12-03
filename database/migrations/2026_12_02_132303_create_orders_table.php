<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number', 40)->unique();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled',
            ])->default('pending');

            $table->enum('payment_status', [
                'pending',
                'partially_paid',
                'paid',
                'failed',
                'refunded',
                'partially_refunded',
            ])->default('pending');

            // Informations historiques du client
            $table->string('customer_name', 150);
            $table->string('customer_email')->nullable();
            $table->string('customer_phone', 30);

            // Adresse de livraison enregistrée au moment de la commande
            $table->string('recipient_name', 150)->nullable();
            $table->string('shipping_address_line1', 255);
            $table->string('shipping_address_line2', 255)->nullable();
            $table->string('shipping_city', 100);
            $table->string('shipping_region', 100)->nullable();
            $table->string('shipping_postal_code', 30)->nullable();
            $table->string('shipping_country', 100)->default('Guinée');

            $table->string('delivery_method', 50)->nullable();

            // Tous les montants sont exprimés en unités monétaires GNF
            $table->char('currency', 3)->default('GNF');
            $table->unsignedBigInteger('items_subtotal')->default(0);
            $table->unsignedBigInteger('discount_total')->default(0);
            $table->unsignedBigInteger('shipping_fee')->default(0);
            $table->unsignedBigInteger('grand_total')->default(0);
            $table->unsignedBigInteger('amount_paid')->default(0);
            $table->unsignedBigInteger('amount_refunded')->default(0);

            $table->text('customer_note')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamp('placed_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['payment_status', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
