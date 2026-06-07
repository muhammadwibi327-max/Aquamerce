<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            // ↑ Kalau produk dihapus, semua gambarnya ikut terhapus

            $table->string('image_path');                  // Path: "products/abc.jpg"
            $table->boolean('is_primary')->default(false); // Gambar utama produk?
            $table->unsignedInteger('sort_order')->default(0); // Urutan tampil gambar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};