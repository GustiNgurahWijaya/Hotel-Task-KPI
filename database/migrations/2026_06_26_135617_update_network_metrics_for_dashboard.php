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
            $table->integer('total_clients')->default(0);
            $table->integer('active_clients')->default(0);
            $table->decimal('downlink_gb', 15, 2)->default(0);
            $table->decimal('uplink_gb', 15, 2)->default(0);
            $table->json('ssid_ranking')->nullable(); // Untuk menyimpan tabel ranking
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
