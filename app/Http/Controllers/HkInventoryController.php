<?php

namespace App\Http\Controllers;

use App\Models\HkInventory;
use Illuminate\Http\Request;

class HkInventoryController extends Controller
{
    // Menampilkan halaman utama inventaris beserta datanya
    public function index()
    {
        $inventories = HkInventory::latest()->get();
        return view('hk.inventory.index', compact('inventories'));
    }

    // Menyimpan item inventaris baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|in:towel,linen,guest_amenities,office_amenities',
            'stock_good' => 'required|integer|min:0',
            'stock_damaged' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'remarks' => 'nullable|string',
        ]);

        HkInventory::create($validated);

        return redirect()->route('hk.inventory.index')->with('success', 'Item inventaris baru berhasil ditambahkan.');
    }

    // Memperbarui stok item (misal saat stock opname atau ada barang rusak baru)
    public function updateStock(Request $request, HkInventory $inventory)
    {
        $validated = $request->validate([
            'stock_good' => 'required|integer|min:0',
            'stock_damaged' => 'required|integer|min:0',
            'remarks' => 'nullable|string',
        ]);

        $inventory->update($validated);

        return redirect()->route('hk.inventory.index')->with('success', 'Stok item ' . $inventory->item_name . ' berhasil diperbarui.');
    }
}