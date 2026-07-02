<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\Itlog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    /**
     * Menampilkan daftar log dari tabel it_logs.
     */
    public function index()
    {
        // Mengurutkan berdasarkan reported_at terbaru
        $logs = Itlog::orderBy('reported_at', 'desc')->paginate(20);

        return view('it.logs.index', compact('logs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'impact_level' => 'required|in:High,Medium,Low',
        ]);

        // Menambahkan reported_at secara otomatis saat ini
        \App\Models\Itlog::create(array_merge($validated, ['reported_at' => now()]));

        return redirect()->route('it.logs.index')->with('success', 'Incident log berhasil ditambahkan.');
    }
}
