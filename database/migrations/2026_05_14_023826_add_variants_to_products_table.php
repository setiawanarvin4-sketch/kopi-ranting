<?php
// ═══════════════════════════════════════════════════════════════
// STEP: Jalankan di terminal
// php artisan make:migration add_variants_to_products_table
// Isi file dengan kode di bawah:
// ═══════════════════════════════════════════════════════════════

// FILE: database/migrations/xxxx_add_variants_to_products_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $table) {
            // Tipe varian: 'none' | 'ice_hot' | 'size'
            $table->string('variant_type')->default('none')->after('is_active');

            // Harga Ice (jika ada varian ice/hot, price = harga Hot)
            $table->unsignedBigInteger('price_ice')->nullable()->after('price');

            // Note tambahan (misal: "Bisa custom manis")
            $table->string('variant_note')->nullable()->after('variant_type');
        });
    }
    public function down(): void {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['variant_type', 'price_ice', 'variant_note']);
        });
    }
};