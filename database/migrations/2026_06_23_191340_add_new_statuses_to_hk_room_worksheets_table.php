<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Pastikan baris fasad DB ini ikut ter-import

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mengeksekusi perubahan modifikasi kolom ENUM secara direct murni lewat SQL
        DB::statement("ALTER TABLE hk_room_worksheets MODIFY COLUMN room_status ENUM(
            'vacant_dirty', 
            'vacant_clean', 
            'occupied', 
            'inspected', 
            'occupied_dirty', 
            'expected_arrival', 
            'expected_departure', 
            'service_refused', 
            'dnd', 
            'ooo', 
            'sleep_out'
        ) NOT NULL DEFAULT 'vacant_dirty'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Mengembalikan ENUM ke versi bawaan awal jika dilakukan rollback migrasi
        DB::statement("ALTER TABLE hk_room_worksheets MODIFY COLUMN room_status ENUM(
            'vacant_dirty', 
            'vacant_clean', 
            'occupied', 
            'inspected'
        ) NOT NULL DEFAULT 'vacant_dirty'");
    }
};