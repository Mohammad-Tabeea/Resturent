<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price', 12, 2);
            $table->timestamps();

            $table->unique(['food_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_sizes');
    }
};
