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
        // Tabel Inventaris Aset
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Misal: Ruijie AP 123
            $table->string('serial_number')->unique();
            $table->string('category'); // Network, Server, PC, Printer
            $table->enum('status', ['active', 'maintenance', 'broken'])->default('active');
            $table->date('purchase_date');
            $table->timestamps();
        });

        // Tabel Log Sistem IT
        Schema::create('it_logs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('impact_level'); // Low, Medium, Critical
            $table->timestamp('reported_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('it_management_tables');
    }
};
