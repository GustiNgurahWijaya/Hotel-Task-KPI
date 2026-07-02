<?php

namespace App\Http\Controllers;

use App\Models\HkRoomWorksheet;
use App\Models\HkInventory;
use App\Models\HkRoomItemUsage;
use App\Models\HkRoster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HkRoomWorksheetController extends Controller
{
    public function index()
    {
        $worksheets = HkRoomWorksheet::with(['attendant', 'itemUsages.inventory'])->latest()->get();

        // Ambil data roster untuk user yang sedang login khusus HARI INI
        $todayRoster = HkRoster::where('user_id', Auth::id())
            ->whereDate('date', Carbon::today())
            ->first();

        $linens = HkInventory::where('category', 'linen')->get();
        $towels = HkInventory::where('category', 'towel')->get();
        $amenities = HkInventory::where('category', 'guest_amenities')->get();

        return view('hk.room_worksheet.index', compact('worksheets', 'linens', 'towels', 'amenities', 'todayRoster'));
    }

    public function store(Request $request)
    {
        // Logika validasi yang aman tanpa mengunci field disabled
        $request->validate([
            'room_number' => 'required|string|max:50',
            'room_status' => 'required|in:vacant_dirty,vacant_clean,occupied,inspected,occupied_dirty,expected_arrival,expected_departure,service_refused,dnd,ooo,sleep_out',
            'assignment_type' => 'required|string',
            'section' => 'nullable|string|max:10',
            'items' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        // Simpan ke database menggunakan ID User yang sedang login
        $worksheet = HkRoomWorksheet::create([
            'room_number' => $request->room_number,
            'room_status' => $request->room_status,
            'assignment_type' => $request->assignment_type,
            'section' => $request->assignment_type === 'RA' ? $request->section : null,
            'attendant_id' => Auth::id(), // Diambil langsung dari auth session
            'notes' => $request->notes
        ]);

        // Simpan data sirkulasi logistik jika ada item yang diisi
        if ($request->has('items')) {
            foreach ($request->items as $inventoryId => $amounts) {
                $qtyIn = isset($amounts['in']) ? (int)$amounts['in'] : 0;
                $qtyOut = isset($amounts['out']) ? (int)$amounts['out'] : 0;

                if ($qtyIn > 0 || $qtyOut > 0) {
                    \App\Models\HkRoomItemUsage::create([
                        'room_worksheet_id' => $worksheet->id,
                        'hk_inventory_id' => $inventoryId,
                        'qty_in' => $qtyIn,
                        'qty_out' => $qtyOut
                    ]);
                }
            }
        }

        return redirect()->route('hk.room_worksheet.index')->with('success', 'Data Room Worksheet berhasil disimpan.');
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'room_status' => 'required|in:vacant_dirty,occupied,vacant_clean,inspected,occupied_dirty,expected_arrival,expected_departure,service_refused,dnd,ooo,sleep_out',
        ]);

        $worksheet = HkRoomWorksheet::findOrFail($id);
        $worksheet->update([
            'room_status' => $request->room_status
        ]);

        return redirect()->route('hk.room_worksheet.index')->with('success', 'Status fisik kamar berhasil diperbarui.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'room_number' => 'required|string|max:50',
            'room_status' => 'required|in:vacant_dirty,occupied,vacant_clean,inspected,occupied_dirty,expected_arrival,expected_departure,service_refused,dnd,ooo,sleep_out',
            'items' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $worksheet = HkRoomWorksheet::findOrFail($id);

        // 1. Update data utama worksheet
        $worksheet->update([
            'room_number' => $request->room_number,
            'room_status' => $request->room_status,
            'notes' => $request->notes,
        ]);

        // 2. Bersihkan item usages lama untuk record ini agar tidak duplikat
        \App\Models\HkRoomItemUsage::where('room_worksheet_id', $worksheet->id)->delete();

        // 3. Masukkan item usages baru hasil editing
        if ($request->has('items')) {
            foreach ($request->items as $inventoryId => $amounts) {
                $qtyIn = isset($amounts['in']) ? (int)$amounts['in'] : 0;
                $qtyOut = isset($amounts['out']) ? (int)$amounts['out'] : 0;

                if ($qtyIn > 0 || $qtyOut > 0) {
                    \App\Models\HkRoomItemUsage::create([
                        'room_worksheet_id' => $worksheet->id,
                        'hk_inventory_id' => $inventoryId,
                        'qty_in' => $qtyIn,
                        'qty_out' => $qtyOut
                    ]);
                }
            }
        }

        return redirect()->route('hk.room_worksheet.index')->with('success', 'Seluruh data worksheet kamar berhasil diperbarui.');
    }
}
