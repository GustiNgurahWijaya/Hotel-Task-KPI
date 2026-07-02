<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Asset extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * * @var array<int, string>
     */
    protected $fillable = [
        'name', 
        'serial_number', 
        'category', 
        'status', 
        'purchase_date',
        'location',
        'qty',
        'remark'
    ];

    /**
     * Konfigurasi cast untuk memastikan tipe data selalu benar saat diakses.
     */
    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'qty'           => 'integer',
        ];
    }

    /**
     * Contoh penggunaan Scope untuk filter status (Opsional)
     * Bisa digunakan untuk: Asset::active()->get();
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}