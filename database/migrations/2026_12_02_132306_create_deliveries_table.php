<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            $table->foreignId('warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            $table->string('delivery_number', 50)->unique();

            $table->string('carrier', 100)->nullable();
            $table->string('tracking_number', 150)->nullable();
            $table->string('delivery_method', 50)->nullable();

            // Coordonnées historiques du destinataire
            $table->string('recipient_name', 150);
            $table->string('recipient_phone', 30);
            $table->string('address_line1', 255);
            $table->string('address_line2', 255)->nullable();
            $table->string('city', 100);
            $table->string('region', 100)->nullable();
            $table->string('postal_code', 30)->nullable();
            $table->string('country', 100)->default('Guinée');

            $table->unsignedBigInteger('delivery_fee')->default(0);

            $table->enum('status', [
                'pending',
                'preparing',
                'picked_up',
                'in_transit',
                'delivered',
                'failed',
                'returned',
                'cancelled',
            ])->default('pending');

            $table->text('notes')->nullable();
            $table->text('failure_reason')->nullable();

            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index('tracking_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
