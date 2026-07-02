<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HkSpecialProject extends Model
{
    use HasFactory;

    // Mengizinkan semua field diisi selama proses insert/update
    protected $guarded = ['id'];

    // Otomatis mengubah string database menjadi objek Carbon agar bisa di-format tanggalnya di Blade
    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'target_date' => 'date',
    ];

    /**
     * Relasi ke model User (Siapa yang mengerjakan tugas ini)
     */
    public function executor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}