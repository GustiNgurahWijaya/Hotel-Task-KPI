<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HkRoster extends Model
{
    use HasFactory;

    protected $table = 'hk_rosters';

    protected $fillable = [
        'user_id',
        'date',
        'shift',
        'assignment_type',
        'section',
        'notes'
    ];

    // Hubungkan Roster dengan Data Karyawan (User)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}