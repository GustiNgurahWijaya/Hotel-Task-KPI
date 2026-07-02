<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HkRoomItemUsage extends Model
{
    use HasFactory;

    protected $table = 'hk_room_item_usage';
    
    // Update fillable dengan qty_in dan qty_out
    protected $fillable = ['room_worksheet_id', 'hk_inventory_id', 'qty_in', 'qty_out'];

    public function inventory()
    {
        return $this->belongsTo(HkInventory::class, 'hk_inventory_id');
    }

    // ================= LOGIKA AMBIL STOK BERDASARKAN BARANG MASUK (IN) =================
    protected static function booted()
    {
        static::created(function ($usage) {
            $inventory = HkInventory::find($usage->hk_inventory_id);
            // Stok gudang berkurang sebanyak barang bersih (In) yang dimasukkan ke kamar
            if ($inventory && $usage->qty_in > 0) {
                $inventory->decrement('stock_good', $usage->qty_in);
            }
        });
    }
}