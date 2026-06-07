<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // KR-20240531-001
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            $table->decimal('distance_km', 5, 1)->default(0);
            $table->integer('subtotal')->default(0);
            $table->integer('ongkir')->default(0);
            $table->integer('total')->default(0);
            $table->enum('payment_method', ['cod', 'qris', 'transfer'])->default('cod');
            $table->enum('delivery_method', ['delivery', 'pickup'])->default('delivery');
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'delivering',
                'done',
                'cancelled'
            ])->default('pending');
            $table->string('estimated_time')->nullable();
            $table->text('notes')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('product_name');
            $table->string('variant')->nullable(); // Hot/Ice
            $table->integer('price');
            $table->integer('qty');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};