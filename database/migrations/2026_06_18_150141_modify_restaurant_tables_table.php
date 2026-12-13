<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurant_tables', function (Blueprint $table) {

            $table->dropColumn([
                'number',
                'seats'
            ]);

            $table->string('name')->after('id');

            $table->integer('capacity')
                ->default(4)
                ->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('restaurant_tables', function (Blueprint $table) {

            $table->dropColumn([
                'name',
                'capacity'
            ]);

            $table->string('number')->after('id');

            $table->integer('seats')
                ->default(4)
                ->after('number');
        });
    }
};