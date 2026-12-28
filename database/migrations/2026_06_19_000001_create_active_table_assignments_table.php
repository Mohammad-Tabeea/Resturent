<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('active_table_assignments', function (Blueprint $table) {
            $table->foreignId('restaurant_table_id')->primary()
                ->constrained('restaurant_tables')->restrictOnDelete();
            $table->foreignId('order_id')->unique()
                ->constrained('orders')->restrictOnDelete();
            $table->foreignId('assigned_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('assigned_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('active_table_assignments');
    }
};
