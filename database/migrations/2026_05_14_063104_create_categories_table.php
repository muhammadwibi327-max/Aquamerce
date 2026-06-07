<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                                  // PK: auto-increment
            $table->string('name');                        // Nama kategori
            $table->string('slug')->unique();              // URL-friendly: "elektronik"
            $table->text('description')->nullable();       // Deskripsi (opsional)
            $table->string('image')->nullable();           // Path gambar
            $table->boolean('is_active')->default(true);   // Kategori aktif?
            $table->timestamps();                          // created_at & updated_at

            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};