<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hk_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            // Kategori: towel, linen, guest amenities, office amenities
            $table->enum('category', ['towel', 'linen', 'guest_amenities', 'office_amenities']);
            $table->integer('stock_good')->default(0);  # Stok layak pakai/bagus
            $table->integer('stock_damaged')->default(0); # Stok rusak/reject
            $table->integer('stock_total')->storedAs('stock_good + stock_damaged'); # Auto-hitung
            $table->string('unit')->default('pcs'); # pcs, pack, roll, dll
            $table->text('remarks')->nullable(); # Catatan lokasi atau keterangan tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hk_inventories');
    }
};