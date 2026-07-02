<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Pastikan fasad DB ter-import di paling atas

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Menambahkan opsi 'FL' ke dalam tipe data ENUM di database MySQL
        DB::statement("ALTER TABLE hk_rosters MODIFY COLUMN assignment_type ENUM('RA', 'PA', 'FL', 'OFF') NOT NULL DEFAULT 'RA'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke opsi bawaan awal jika dilakukan rollback
        DB::statement("ALTER TABLE hk_rosters MODIFY COLUMN assignment_type ENUM('RA', 'PA', 'OFF') NOT NULL DEFAULT 'RA'");
    }
};