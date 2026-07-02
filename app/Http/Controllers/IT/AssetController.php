<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    /**
     * Menampilkan daftar semua aset
     */
    public function index()
    {
        // Mengambil semua data aset, diurutkan dari yang terbaru
        $assets = Asset::latest()->get();
        return view('it.assets.index', compact('assets'));
    }

    /**
     * Menyimpan aset baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input untuk memastikan data yang masuk benar
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'serial_number' => 'required|string|unique:assets,serial_number',
            'category'      => 'required|string',
            'status'        => 'required|in:active,maintenance,broken',
            'purchase_date' => 'required|date',
            'location'      => 'nullable|string',
            'qty'           => 'required|integer|min:1',
            'remark'        => 'nullable|string',
        ]);

        // Simpan ke database
        Asset::create($validated);

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->route('it.assets.index')->with('success', 'Aset berhasil ditambahkan!');
    }
}