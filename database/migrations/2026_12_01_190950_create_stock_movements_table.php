<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('type', [
                'in',
                'out',
                'adjustment_in',
                'adjustment_out',
                'reservation',
                'release',
            ]);

            $table->unsignedInteger('quantity');

            $table->unsignedBigInteger('unit_cost')->nullable();

            $table->string('reference_type', 100)->nullable();
            $table->string('reference_number', 100)->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('occurred_at');

            $table->timestamps();

            $table->index(['product_id', 'occurred_at']);
            $table->index(['warehouse_id', 'occurred_at']);
            $table->index(['type', 'occurred_at']);
            $table->index('reference_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
