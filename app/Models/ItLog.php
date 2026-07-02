<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itlog extends Model
{
    // Menggunakan nama tabel sesuai database Anda
    protected $table = 'it_logs';

    // Kolom yang diizinkan untuk diisi
    protected $fillable = [
        'title', 
        'description', 
        'impact_level', 
        'reported_at'
    ];

    // Otomatis menganggap kolom timestamp adalah datetime
    protected $casts = [
        'reported_at' => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];
}