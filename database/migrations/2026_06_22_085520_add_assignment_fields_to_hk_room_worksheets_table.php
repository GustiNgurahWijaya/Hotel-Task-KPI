<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hk_room_worksheets', function (Blueprint $table) {
            // Menentukan tipe tugas: Room Attendant (RA) atau Public Area (PA)
            $table->enum('assignment_type', ['RA', 'PA'])->default('RA')->after('room_status');
            
            // Menentukan nomor section (hanya diisi jika bertugas sebagai RA)
            $table->string('section')->nullable()->after('assignment_type'); # 1, 2, atau null untuk PA
        });
    }

    public function down(): void
    {
        Schema::table('hk_room_worksheets', function (Blueprint $table) {
            $table->dropColumn(['assignment_type', 'section']);
        });
    }
};