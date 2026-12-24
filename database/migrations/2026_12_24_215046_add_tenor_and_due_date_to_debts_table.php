<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('debts', function (Blueprint $table) {
            $table->unsignedTinyInteger('tenor_months')->nullable()->after('remaining_debt');
            $table->date('due_date')->nullable()->after('tenor_months');
        });
    }

    public function down(): void
    {
        Schema::table('debts', function (Blueprint $table) {
            $table->dropColumn(['tenor_months', 'due_date']);
        });
    }
};