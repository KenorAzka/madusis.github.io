<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'product_unit_id')) {
                $table->unsignedBigInteger('product_unit_id')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('order_items', 'unit_name_snapshot')) {
                $table->string('unit_name_snapshot', 32)->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('order_items', 'conversion_snapshot')) {
                $table->unsignedInteger('conversion_snapshot')->default(1)->after('unit_name_snapshot');
            }
            if (!Schema::hasColumn('order_items', 'base_qty_deducted')) {
                $table->unsignedInteger('base_qty_deducted')->default(0)->after('conversion_snapshot');
            }
            if (!Schema::hasColumn('order_items', 'packs_unpacked')) {
                $table->unsignedInteger('packs_unpacked')->default(0)->after('base_qty_deducted');
            }
            if (!Schema::hasColumn('order_items', 'loose_deducted')) {
                $table->unsignedInteger('loose_deducted')->default(0)->after('packs_unpacked');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            try {
                $table->dropForeign(['product_unit_id']);
            } catch (\Throwable $e) {
                // Abaikan jika FK tidak ada
            }

            $cols = [
                'unit_name_snapshot',
                'conversion_snapshot',
                'base_qty_deducted',
                'packs_unpacked',
                'loose_deducted',
            ];

            foreach ($cols as $col) {
                if (Schema::hasColumn('order_items', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};