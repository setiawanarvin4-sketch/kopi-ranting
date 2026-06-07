<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('promos', function (Blueprint $table) {
            $table->integer('promo_price')->nullable()->after('product_id');
            $table->integer('discount_percent')->nullable()->after('promo_price');
        });
    }
    public function down(): void {
        Schema::table('promos', function (Blueprint $table) {
            $table->dropColumn(['promo_price', 'discount_percent']);
        });
    }
};