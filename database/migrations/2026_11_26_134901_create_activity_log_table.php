<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('actor_id')->nullable()->index();
            $table->string('actor_name')->nullable();
            $table->string('actor_role', 30)->nullable()->index();
            $table->string('customer_name')->nullable()->index();
            $table->string('module', 40)->index(); // debt, product, employee, backup, order, auth
            $table->string('action', 40)->index(); // created, updated, deleted, paid, installment, void, backup, restore, login, logout
            $table->string('target_id')->nullable();
            $table->text('description');
            $table->json('meta')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};