<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            // ↑ FK ke categories.id | onDelete cascade = kalau kategori dihapus, produknya ikut terhapus

            $table->string('name');
            $table->string('slug')->unique();              // URL: "wireless-earbuds-premium"
            $table->text('description')->nullable();
            $table->text('short_description')->nullable(); // Deskripsi pendek untuk card
            $table->decimal('price', 15, 2);              // Harga normal (max 15 digit, 2 desimal)
            $table->decimal('discount_price', 15, 2)->nullable(); // Harga diskon (opsional)
            $table->unsignedInteger('stock')->default(0);  // Stok tidak boleh minus
            $table->decimal('weight', 8, 2)->nullable();   // Berat (gram), untuk hitung ongkir
            $table->boolean('is_active')->default(true);   // Produk tampil?
            $table->boolean('is_featured')->default(false);// Tampil di homepage?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};