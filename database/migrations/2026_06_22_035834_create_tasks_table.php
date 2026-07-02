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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            
            // Departemen yang dituju untuk mengerjakan task ini
            $table->enum('department', ['IT', 'HK', 'ENG', 'ACCT', 'FO', 'SPA', 'REST', 'HR']);
            
            // Tingkat urgensi pekerjaan
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            
            // Status alur kerja (Workflow)
            $table->enum('status', ['pending', 'in_progress', 'completed', 'canceled'])->default('pending');
            
            // Relasi User (Siapa yang buat, dan siapa yang handle)
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            
            // --- TIMESTAMP UNTUK LOG KPI ---
            $table->timestamp('accepted_at')->nullable();   // Kapan staf klik 'in_progress' (Response Time)
            $table->timestamp('completed_at')->nullable();  // Kapan staf klik 'completed' (Resolution Time)
            
            $table->timestamps(); // Ini otomatis membuat created_at (Kapan tugas dibuat) dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};