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
        Schema::table('network_metrics', function (Blueprint $table) {
            $table->json('user_ranking_ssid')->nullable(); // Simpan data tabel User Ranking
            $table->json('traffic_ranking_ssid')->nullable(); // Simpan data tabel Traffic Ranking
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('network_metrics', function (Blueprint $table) {
            //
        });
    }
};
