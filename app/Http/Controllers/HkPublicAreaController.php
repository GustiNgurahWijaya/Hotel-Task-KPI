<?php

namespace App\Http\Controllers;

use App\Models\HkPublicArea;
use App\Models\HkInventory;
use App\Models\HkPaItemUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HkPublicAreaController extends Controller
{
    public function index()
    {
        $logs = HkPublicArea::with(['attendant', 'itemUsages.inventory'])->latest()->get();
        
        // Ambil amenitites & kebutuhan office yang stoknya > 0 untuk dipasang di form checklist
        $supplies = HkInventory::whereIn('category', ['guest_amenities', 'office_amenities'])
            ->where('stock_good', '>', 0)
            ->get();

        return view('hk.public_area.index', compact('logs', 'supplies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'area_name' => 'required|string|max:100',
            'task_type' => 'required|in:dusting,mopping,glass_cleaning,deep_cleaning,general',
            'status' => 'required|in:pending,cleaned,inspected',
            'items' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $paLog = HkPublicArea::create([
            'area_name' => $request->area_name,
            'task_type' => $request->task_type,
            'status' => $request->status,
            'attendant_id' => Auth::id(),
            'notes' => $request->notes
        ]);

        if ($request->has('items')) {
            foreach ($request->items as $inventoryId => $qty) {
                if ((int)$qty > 0) {
                    HkPaItemUsage::create([
                        'public_area_id' => $paLog->id,
                        'hk_inventory_id' => $inventoryId,
                        'qty_used' => (int)$qty
                    ]);
                }
            }
        }

        return redirect()->route('hk.public_area.index')->with('success', 'Log aktivitas Public Area berhasil disimpan.');
    }
}