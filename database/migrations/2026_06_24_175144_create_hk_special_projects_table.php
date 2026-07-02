<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hk_special_projects', function (Blueprint $table) {
            $table->id();
            $table->string('task_name'); // Nama project. Contoh: "Sikat Lumut Gazebo Sektor 2", "Deep Cleaning AC Lobby"
            $table->enum('type', ['weekly', 'monthly'])->default('weekly'); // Jenis durasi project
            
            // KUNCI PERBAIKAN: Menambahkan acuan target jadwal dari Manager
            $table->string('target_day')->nullable(); // Untuk menyimpan Senin, Selasa, dst
            $table->string('target_month')->nullable(); // Untuk menyimpan Januari, Februari, dst

            // Tracking Eksekutor (Dihubungkan ke tabel users, boleh kosong saat awal dibuat)
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            
            // Kolom penyimpan data shift otomatis dari tabel hk_rosters
            $table->string('executing_shift')->nullable(); 

            // Log Jam Kerja Lapangan
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            // Status Alur Kerja
            $table->enum('status', ['pending', 'progress', 'cleaned'])->default('pending');
            
            // Penyimpanan File Image Bukti Visual (Before After)
            $table->string('image_before')->nullable();
            $table->string('image_after')->nullable();
            
            $table->text('notes')->nullable(); // Catatan tambahan atau kendala dari tim HK
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hk_special_projects');
    }
};