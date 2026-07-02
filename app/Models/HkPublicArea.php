<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HkPublicArea extends Model
{
    use HasFactory;

    protected $table = 'hk_public_areas';
    protected $fillable = ['area_name', 'task_type', 'status', 'attendant_id', 'notes'];

    public function attendant()
    {
        return $this->belongsTo(User::class, 'attendant_id');
    }

    public function itemUsages()
    {
        return $this->hasMany(HkPaItemUsage::class, 'public_area_id');
    }
}