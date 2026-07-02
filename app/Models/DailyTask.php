<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyTask extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',             // checklist, activity, action_plan
        'task',             // Deskripsi pekerjaan
        'status',           // pending, in_progress, completed
        'due_date',         // Tanggal tugas dibuat
        'photo_before',     // Path foto awal
        'photo_after',      // Path foto akhir
        'completed_at',     // Waktu selesai
        'location',         // Lokasi pengerjaan (Baru)
        'planned_date',     // Tanggal rencana kerja (Baru)
        'completion_date',  // Tanggal target selesai (Baru)
        'checked_by',       // Nama user yang melakukan checklist (Baru)
    ];

    /**
     * Get the attributes that should be cast.
     * Memastikan kolom tanggal terbaca sebagai object Carbon
     */
    protected $casts = [
        'due_date'        => 'datetime',
        'completed_at'    => 'datetime',
        'planned_date'    => 'date',
        'completion_date' => 'date',
    ];
}