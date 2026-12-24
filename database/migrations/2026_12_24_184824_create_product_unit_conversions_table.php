<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_unit_conversions', function (Blueprint $table) {
            $table->id();
            $table->string('product_id', 64);
            $table->foreignId('from_unit_id')->nullable()->constrained('product_units')->nullOnDelete();
            $table->foreignId('to_unit_id')->nullable()->constrained('product_units')->nullOnDelete();
            $table->unsignedInteger('from_qty');
            $table->unsignedInteger('to_base_qty');
            $table->string('user_id', 64)->nullable()->index();
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();

            $table->index(['product_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_unit_conversions');
    }
};