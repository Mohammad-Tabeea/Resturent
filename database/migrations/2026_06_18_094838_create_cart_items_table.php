<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->foreignId('food_size_id')->nullable()->constrained('food_sizes')->nullOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->json('customizations')->nullable();
            $table->text('special_instructions')->nullable();
            $table->timestamps();

            $table->index(['cart_id', 'food_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
