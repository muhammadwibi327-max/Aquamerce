<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION: Membuat tabel wishlists
 *
 * FUNGSI:
 * File ini bertugas membuat tabel `wishlists` di database MySQL.
 * Tabel ini menyimpan hubungan antara user dan produk yang di-wishlist.
 *
 * CARA KERJA:
 * - Saat user klik ❤️ pada product card, data user_id + product_id disimpan ke tabel ini
 * - Setiap baris = 1 produk yang di-wishlist oleh 1 user
 * - unique(['user_id', 'product_id']) mencegah duplikasi (produk sama di-wishlist 2x)
 *
 * CARA MENJALANKAN:
 * php artisan migrate
 */

return new class extends Migration
{
    /**
     * Jalankan migration → membuat tabel
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();                          // Primary key auto increment
            $table->foreignId('user_id')           // Foreign key ke tabel users
                  ->constrained()                  // Otomatis referensi users.id
                  ->onDelete('cascade');            // Jika user dihapus, wishlist ikut terhapus
            $table->foreignId('product_id')        // Foreign key ke tabel products
                  ->constrained()                  // Otomatis referensi products.id
                  ->onDelete('cascade');            // Jika produk dihapus, wishlist ikut terhapus
            $table->timestamps();                  // created_at & updated_at

            // PENTING: Kombinasi user_id + product_id harus UNIK
            // Ini mencegah user me-wishlist produk yang sama 2x
            $table->unique(['user_id', 'product_id']);
        });
    }

    /**
     * Rollback migration → hapus tabel
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};