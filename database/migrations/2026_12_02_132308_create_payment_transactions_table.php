<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payment_id')
                ->constrained('payments')
                ->restrictOnDelete();

            $table->enum('type', [
                'authorization',
                'capture',
                'charge',
                'refund',
                'void',
                'adjustment',
            ]);

            $table->enum('status', [
                'pending',
                'succeeded',
                'failed',
            ])->default('pending');

            $table->unsignedBigInteger('amount');
            $table->char('currency', 3)->default('GNF');

            $table->string('provider', 100)->nullable();
            $table->string('provider_transaction_id', 191)->nullable();

            $table->string('idempotency_key', 100)->nullable()->unique();

            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();

            $table->text('failure_reason')->nullable();

            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['payment_id', 'status']);
            $table->index('provider_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
