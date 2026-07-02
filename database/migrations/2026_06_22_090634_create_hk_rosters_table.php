<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hk_rosters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); # Staff HK
            $table->date('date'); # Tanggal kerja
            $table->enum('shift', ['morning', 'evening', 'night', 'off'])->default('morning'); # Pilihan Shift / Libur
            $table->enum('assignment_type', ['RA', 'PA', 'OFF'])->default('RA'); # RA, PA, atau OFF
            $table->string('section')->nullable(); # Section 1, Section 2, atau null jika PA/OFF
            $table->text('notes')->nullable(); # Catatan khusus tugas tambahan
            $table->timestamps();
            
            // Mencegah duplikasi jadwal untuk staff yang sama di hari yang sama
            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hk_rosters');
    }
};