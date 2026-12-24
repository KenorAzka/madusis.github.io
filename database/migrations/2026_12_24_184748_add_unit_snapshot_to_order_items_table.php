<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('product_unit_id')
                ->nullable()
                ->after('product_id')
                ->constrained('product_units')
                ->nullOnDelete();
            $table->string('unit_name_snapshot', 32)->nullable()->after('product_unit_id');
            $table->unsignedInteger('conversion_snapshot')->default(1)->after('unit_name_snapshot');
            $table->unsignedInteger('base_qty_deducted')->default(0)->after('conversion_snapshot');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_unit_id');
            $table->dropColumn([
                'unit_name_snapshot',
                'conversion_snapshot',
                'base_qty_deducted',
            ]);
        });
    }
};