<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Utama Worksheet Kamar
        Schema::create('hk_room_worksheets', function (Blueprint $table) {
            $table->id();
            $table->string('room_number'); # Contoh: Villa 101, Room 202
            $table->enum('room_status', ['occupied', 'vacant_clean', 'vacant_dirty', 'inspected'])->default('vacant_dirty');
            $table->foreignId('attendant_id')->constrained('users')->onDelete('cascade'); # Staff HK yang mengerjakan
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Pivot Relasi Penggunaan Barang (Linen, Towel, Amenities)
        Schema::create('hk_room_item_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_worksheet_id')->constrained('hk_room_worksheets')->onDelete('cascade');
            $table->foreignId('hk_inventory_id')->constrained('hk_inventories')->onDelete('cascade');
            $table->integer('qty_used')->default(1); # Jumlah yang ditaruh di kamar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hk_room_item_usage');
        Schema::dropIfExists('hk_room_worksheets');
    }
};