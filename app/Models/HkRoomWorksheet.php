<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HkRoomWorksheet extends Model
{
    use HasFactory;

    protected $table = 'hk_room_worksheets';
    protected $fillable = ['room_number', 'room_status', 'assignment_type', 'section', 'attendant_id', 'notes'];

    // Relasi ke User (Attendant)
    public function attendant()
    {
        return $this->belongsTo(User::class, 'attendant_id');
    }

    // Relasi ke Item yang digunakan di kamar ini
    public function itemUsages()
    {
        return $this->hasMany(HkRoomItemUsage::class, 'room_worksheet_id');
    }
}