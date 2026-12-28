<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('original_unit_price', 12, 2)->after('unit_price');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('original_unit_price');
            $table->decimal('offer_discount_percentage', 5, 2)->default(0)->after('discount_amount');
            $table->foreignId('offer_id')->nullable()->after('offer_discount_percentage')
                ->constrained('offers')->nullOnDelete();
            $table->string('offer_title_snapshot')->nullable()->after('offer_id');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('offer_id');
            $table->dropColumn([
                'original_unit_price',
                'discount_amount',
                'offer_discount_percentage',
                'offer_title_snapshot',
            ]);
        });
    }
};
