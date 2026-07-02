<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\NetworkMetric;
use Illuminate\Http\Request;

class NetworkController extends Controller
{
    public function index()
    {
        // Mengambil semua data metrik berdasarkan tanggal
        $stats = NetworkMetric::orderBy('report_date', 'asc')->get();
        
        // Perhitungan untuk KPI Cards
        $totals = [
            'total'    => $stats->sum('total_clients'),
            'active'   => $stats->sum('active_clients'),
            'downlink' => $stats->sum('downlink_gb'),
            'uplink'   => $stats->sum('uplink_gb'),
        ];

        // Data untuk 4 grafik kecil (Sparkline)
        $chartData = [
            'labels'   => $stats->pluck('report_date')->map(fn($d) => $d->format('d M Y')),
            'clients'  => $stats->pluck('total_clients')->map(fn($v) => (float)$v),
            'active'   => $stats->pluck('active_clients')->map(fn($v) => (float)$v),
            'downlink' => $stats->pluck('downlink_gb')->map(fn($v) => (float)$v),
            'uplink'   => $stats->pluck('uplink_gb')->map(fn($v) => (float)$v),
        ];

        // Pengolahan data untuk tren SSID (Client & Traffic, Mingguan & Bulanan)
        $ssidTrends = [
            'weekly' => ['client' => [], 'traffic' => []],
            'monthly' => ['client' => [], 'traffic' => []]
        ];

        foreach ($stats as $stat) {
            $dateKey = $stat->report_date->format('d M');
            $monthKey = $stat->report_date->format('F Y');

            // Agregasi Client
            foreach ($stat->user_ranking_ssid ?? [] as $item) {
                $ssid = $item['ssid'];
                $client = $item['client'];
                $ssidTrends['weekly']['client'][$ssid][$dateKey] = $client;
                $ssidTrends['monthly']['client'][$ssid][$monthKey] = ($ssidTrends['monthly']['client'][$ssid][$monthKey] ?? 0) + $client;
            }

            // Agregasi Traffic
            foreach ($stat->traffic_ranking_ssid ?? [] as $item) {
                $ssid = $item['ssid'];
                $traffic = $item['traffic'];
                $ssidTrends['weekly']['traffic'][$ssid][$dateKey] = $traffic;
                $ssidTrends['monthly']['traffic'][$ssid][$monthKey] = ($ssidTrends['monthly']['traffic'][$ssid][$monthKey] ?? 0) + $traffic;
            }
        }

        return view('it.network.index', compact('stats', 'totals', 'chartData', 'ssidTrends'));
    }

    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'report_date'    => 'required|date',
            'total_clients'  => 'required|numeric',
            'active_clients' => 'required|numeric',
            'downlink_gb'    => 'required|numeric',
            'uplink_gb'      => 'required|numeric',
        ]);

        // Mengolah array dari input modal
        $userRankings = [];
        if ($request->has('ssid_u')) {
            foreach ($request->ssid_u as $i => $ssid) {
                $userRankings[] = ['ssid' => $ssid, 'client' => (int)($request->client_u[$i] ?? 0)];
            }
        }

        $trafficRankings = [];
        if ($request->has('ssid_t')) {
            foreach ($request->ssid_t as $i => $ssid) {
                $trafficRankings[] = ['ssid' => $ssid, 'traffic' => (float)($request->traffic_t[$i] ?? 0)];
            }
        }

        NetworkMetric::create(array_merge($validated, [
            'metric_type'          => 'weekly_report',
            'user_ranking_ssid'    => $userRankings,
            'traffic_ranking_ssid' => $trafficRankings,
        ]));

        return redirect()->route('it.network.index')->with('success', 'Data berhasil ditambahkan!');
    }
}