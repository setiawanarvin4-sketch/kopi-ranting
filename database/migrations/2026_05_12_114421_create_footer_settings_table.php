<?php
// ═══════════════════════════════════════════════════════════════
// STEP 1 — Jalankan di terminal:
// php artisan make:migration create_footer_settings_table
// Lalu isi file migration yang dibuat dengan kode di bawah:
// ═══════════════════════════════════════════════════════════════

// FILE: database/migrations/xxxx_create_footer_settings_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general'); // general, links, contact, hours, social
            $table->string('label');                     // label untuk admin UI
            $table->string('type')->default('text');     // text, textarea, url, email, toggle
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('footer_settings');
    }
};