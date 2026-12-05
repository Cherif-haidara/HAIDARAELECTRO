<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'pending',
                'awaiting_shipping_fee',
                'awaiting_customer_confirmation',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ) NOT NULL DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE orders
            SET status = 'pending'
            WHERE status IN (
                'awaiting_shipping_fee',
                'awaiting_customer_confirmation'
            )
        ");

        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'pending',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ) NOT NULL DEFAULT 'pending'
        ");
    }
};
