<?php
// database/migrations/2025_08_25_000004_create_budget_limits_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('budget_limits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
            $table->decimal('limit_amount', 15, 2);
            $table->date('month'); // contoh: 2025-08
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_limits');
    }
};
