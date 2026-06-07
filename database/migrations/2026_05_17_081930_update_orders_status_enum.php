<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum column untuk status order
        // Menambah nilai baru sesuai kebutuhan Aquamerce
        DB::statement("
            ALTER TABLE orders
            MODIFY COLUMN status
            ENUM('pending','diproses','dikemas','dikirim','selesai','dibatalkan')
            DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY COLUMN status
            ENUM('pending','processing','shipped','delivered','cancelled')
            DEFAULT 'pending'
        ");
    }
};