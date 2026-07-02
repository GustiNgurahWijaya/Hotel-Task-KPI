<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NetworkMetric extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Menambahkan kolom ranking SSID untuk penyimpanan data terstruktur per minggu.
     */
    protected $fillable = [
        'metric_type',
        'period_type',
        'report_date',
        'total_clients',
        'active_clients',
        'downlink_gb',
        'uplink_gb',
        'value',
        'user_ranking_ssid',      // Data JSON User Ranking
        'traffic_ranking_ssid',   // Data JSON Traffic Ranking
        'data_payload'            // Data tambahan jika diperlukan
    ];

    /**
     * Memastikan tipe data selalu benar saat diakses.
     * Menggunakan casting otomatis agar JSON tersimpan rapi dan mudah diolah sebagai Array.
     */
    protected function casts(): array
    {
        return [
            'report_date'          => 'date',
            'downlink_gb'          => 'decimal:2',
            'uplink_gb'            => 'decimal:2',
            'value'                => 'decimal:2',
            'user_ranking_ssid'    => 'array', // Konversi otomatis JSON ke Array
            'traffic_ranking_ssid' => 'array', // Konversi otomatis JSON ke Array
            'data_payload'         => 'array',
        ];
    }
}