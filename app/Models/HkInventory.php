<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HkInventory extends Model
{
    use HasFactory;

    protected $table = 'hk_inventories';

    protected $fillable = [
        'item_name',
        'category',
        'stock_good',
        'stock_damaged',
        'unit',
        'remarks'
    ];
}