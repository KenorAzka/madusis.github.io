<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'pack_size')) {
                $table->unsignedInteger('pack_size')->default(1)->after('unit');
            }
            if (!Schema::hasColumn('products', 'loose_stock')) {
                $table->unsignedInteger('loose_stock')->default(0)->after('stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'loose_stock')) {
                $table->dropColumn('loose_stock');
            }
            if (Schema::hasColumn('products', 'pack_size')) {
                $table->dropColumn('pack_size');
            }
        });
    }
};