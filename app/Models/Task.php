<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi massal
    protected $fillable = [
        'title',
        'description',
        'department',
        'priority',
        'status',
        'created_by',
        'assigned_to',
        'accepted_at',
        'completed_at'
    ];

    // Mengonversi kolom tanggal menjadi objek Carbon secara otomatis
    protected $casts = [
        'accepted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Relasi: Tugas ini dibuat oleh siapa?
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi: Tugas ini dikerjakan/di-assign ke siapa?
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}