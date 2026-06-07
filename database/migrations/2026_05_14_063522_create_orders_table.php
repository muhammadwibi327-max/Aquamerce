<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();      // Contoh: "AQM-20240101-0001"
            $table->decimal('subtotal', 15, 2);           // Total sebelum ongkir
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->decimal('total', 15, 2);              // Grand total
            $table->enum('status', [
                'pending',    // Menunggu pembayaran
                'processing', // Sedang diproses
                'shipped',    // Sudah dikirim
                'delivered',  // Sudah diterima
                'cancelled',  // Dibatalkan
            ])->default('pending');
            $table->string('payment_method')->nullable();  // "transfer", "gopay", dll
            $table->string('payment_status')->default('unpaid'); // "unpaid" / "paid"
            $table->text('shipping_address');              // Alamat lengkap
            $table->string('shipping_city')->nullable();
            $table->string('shipping_province')->nullable();
            $table->string('shipping_postal_code')->nullable();
            $table->text('notes')->nullable();             // Catatan dari pembeli
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};