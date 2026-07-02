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
            $table->json('data_payload')->nullable(); // Menambahkan kolom JSON
        });
    }

    public function down(): void
    {
        Schema::table('network_metrics', function (Blueprint $table) {
            $table->dropColumn('data_payload');
        });
    }
};
