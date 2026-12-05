<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE order_status_histories
            MODIFY from_status ENUM(
                'pending',
                'awaiting_shipping_fee',
                'awaiting_customer_confirmation',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ) NULL
        ");

        DB::statement("
            ALTER TABLE order_status_histories
            MODIFY to_status ENUM(
                'pending',
                'awaiting_shipping_fee',
                'awaiting_customer_confirmation',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        if (DB::table('order_status_histories')
            ->whereIn('from_status', [
                'awaiting_shipping_fee',
                'awaiting_customer_confirmation',
            ])->orWhereIn('to_status', [
                'awaiting_shipping_fee',
                'awaiting_customer_confirmation',
            ])->exists()) {
            throw new RuntimeException(
                'Impossible de supprimer les statuts utilisés dans les historiques.'
            );
        }

        DB::statement("
            ALTER TABLE order_status_histories
            MODIFY from_status ENUM(
                'pending','confirmed','processing',
                'shipped','delivered','cancelled'
            ) NULL
        ");

        DB::statement("
            ALTER TABLE order_status_histories
            MODIFY to_status ENUM(
                'pending','confirmed','processing',
                'shipped','delivered','cancelled'
            ) NOT NULL
        ");
    }
};
