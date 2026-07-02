<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hk_room_item_usage', function (Blueprint $table) {
            // Hapus kolom qty_used yang lama
            $table->dropColumn('qty_used');
            
            // Tambahkan kolom qty_in dan qty_out sesuai format kertas
            $table->integer('qty_in')->default(0)->after('hk_inventory_id');  # Barang Bersih Masuk
            $table->integer('qty_out')->default(0)->after('qty_in');          # Barang Kotor Keluar
        });
    }

    public function down(): void
    {
        Schema::table('hk_room_item_usage', function (Blueprint $table) {
            $table->dropColumn(['qty_in', 'qty_out']);
            $table->integer('qty_used')->default(0)->after('hk_inventory_id');
        });
    }
};