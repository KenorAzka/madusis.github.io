<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debt_payments', function (Blueprint $table) {
            $table->string('id', 50)->primary();
            $table->string('debt_id', 50);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('debt_id')
                  ->references('id')
                  ->on('debts')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
    }
};