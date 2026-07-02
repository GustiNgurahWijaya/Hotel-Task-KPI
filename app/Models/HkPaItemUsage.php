<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HkPaItemUsage extends Model
{
    use HasFactory;

    protected $table = 'hk_pa_item_usage';
    protected $fillable = ['public_area_id', 'hk_inventory_id', 'qty_used'];

    public function inventory()
    {
        return $this->belongsTo(HkInventory::class, 'hk_inventory_id');
    }

    protected static function booted()
    {
        static::created(function ($usage) {
            $inventory = HkInventory::find($usage->hk_inventory_id);
            if ($inventory && $usage->qty_used > 0) {
                $inventory->decrement('stock_good', $usage->qty_used);
            }
        });
    }
}