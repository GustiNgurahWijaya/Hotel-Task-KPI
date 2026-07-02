<?php

namespace App\Http\Controllers;

use App\Models\HkRoster;
use App\Models\User;
use Illuminate\Http\Request;

class HkRosterController extends Controller
{
    public function index()
    {
        // Ambil data roster bulan ini beserta informasi staffnya
        $rosters = HkRoster::with('user')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->orderBy('date', 'asc')
            ->get();

        // Ambil data user yang terdaftar di departemen Housekeeping (HK) untuk pilihan dropdown form
        $hkStaffs = User::where('department', 'HK')->get();

        return view('hk.roster.index', compact('rosters', 'hkStaffs'));
    }

    public function store(Request $request)
    {
        // 1. SINKRONISASI ROLE UTAMA (Mengizinkan superadmin dan manager)
        if (auth()->user()->role !== 'superadmin' && auth()->user()->role !== 'manager') {
            abort(403, '🔒 Akses ditolak! Anda tidak memiliki akses untuk mengatur jadwal roster.');
        }

        // 2. VALIDASI DATA (Sudah ditambahkan opsi FL untuk Afternoon Shift)
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'shift' => 'required|in:morning,evening,night,off',
            'assignment_type' => 'required|in:RA,PA,FL,OFF', // Ditambahkan 'FL'
            'section' => 'nullable|string|max:10',
            'notes' => 'nullable|string',
        ]);

        // Jika tipe OFF, PA, atau FL (Floater Sore), otomatis kosongkan nilai section sebelum disimpan
        if (in_array($validated['assignment_type'], ['PA', 'FL', 'OFF'])) {
            $validated['section'] = null;
        }

        // Simpan atau update jika jadwal di tanggal tersebut sudah ada (Upsert)
        HkRoster::updateOrCreate(
            ['user_id' => $validated['user_id'], 'date' => $validated['date']],
            $validated
        );

        return redirect()->route('hk.roster.index')->with('success', 'Jadwal Roster karyawan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        // Fitur hapus roster khusus superadmin dan manager
        if (auth()->user()->role !== 'superadmin' && auth()->user()->role !== 'manager') {
            abort(403, '🔒 Akses ditolak!');
        }

        $roster = HkRoster::findOrFail($id);
        $roster->delete();

        return redirect()->route('hk.roster.index')->with('success', 'Jadwal Roster berhasil dihapus.');
    }
}