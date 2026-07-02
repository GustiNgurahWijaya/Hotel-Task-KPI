<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Utama Log Public Area
        Schema::create('hk_public_areas', function (Blueprint $table) {
            $table->id();
            $table->string('area_name'); # Contoh: Lobby, Gym, Main Pool, Public Toilet
            $table->enum('task_type', ['dusting', 'mopping', 'glass_cleaning', 'deep_cleaning', 'general']);
            $table->enum('status', ['pending', 'cleaned', 'inspected'])->default('cleaned');
            $table->foreignId('attendant_id')->constrained('users')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Pivot Penggunaan Bahan Pembersih / Amenities di Public Area
        Schema::create('hk_pa_item_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('public_area_id')->constrained('hk_public_areas')->onDelete('cascade');
            $table->foreignId('hk_inventory_id')->constrained('hk_inventories')->onDelete('cascade');
            $table->integer('qty_used')->default(1); # Jumlah yang dihabiskan/ditaruh di area tersebut
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hk_pa_item_usage');
        Schema::dropIfExists('hk_public_areas');
    }
};