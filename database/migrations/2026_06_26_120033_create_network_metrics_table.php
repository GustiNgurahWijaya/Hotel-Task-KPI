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
        Schema::create('network_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('metric_type'); // Contoh: 'traffic_downlink', 'traffic_uplink', 'client_count'
            $table->decimal('value', 15, 2); // Nilai metrik (menggunakan decimal agar presisi)
            $table->string('period_type'); // Menyimpan kategori: 'daily', 'weekly', 'monthly'
            $table->date('report_date'); // Tanggal data tersebut diambil dari PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('network_metrics');
    }
};