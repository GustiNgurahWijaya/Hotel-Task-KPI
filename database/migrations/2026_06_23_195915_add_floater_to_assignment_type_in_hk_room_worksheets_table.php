<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Pastikan menggunakan fasad DB

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Daftarkan opsi 'FL' ke dalam tipe ENUM tabel hk_room_worksheets
        DB::statement("ALTER TABLE hk_room_worksheets MODIFY COLUMN assignment_type ENUM('RA', 'PA', 'FL', 'OFF') NOT NULL DEFAULT 'RA'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke struktur awal jika dilakukan rollback
        DB::statement("ALTER TABLE hk_room_worksheets MODIFY COLUMN assignment_type ENUM('RA', 'PA', 'OFF') NOT NULL DEFAULT 'RA'");
    }
};