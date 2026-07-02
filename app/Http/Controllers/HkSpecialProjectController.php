<?php

namespace App\Http\Controllers;

use App\Models\HkSpecialProject;
use App\Models\HkRoster; // Memanggil model roster Anda agar terbaca di backend
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HkSpecialProjectController extends Controller
{
    /**
     * Menampilkan daftar Special Project dengan fitur filter pencarian
     */
    public function index(Request $request)
    {
        $query = HkSpecialProject::with('executor');

        // 1. Filter Berdasarkan Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 2. Filter Berdasarkan Jenis Project (weekly / monthly)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 3. Filter Berdasarkan Siapa yang Mengerjakan
        if ($request->filled('user_id')) {
            $query->where('assigned_to', $request->user_id);
        }

        // 4. Filter Rentang Waktu Periode (Hanya jika user memilih filternya)
        if ($request->filled('period')) {
            if ($request->period == 'weekly') {
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($request->period == 'monthly') {
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
            }
        }

        // Ambil data hasil filter
        $projects = $query->orderBy('created_at', 'desc')->get();
        
        // Ambil semua data user untuk pilihan dropdown filter di view
        $users = User::orderBy('name', 'asc')->get();

        return view('hk.special_projects.index', compact('projects', 'users'));
    }

    /**
     * MENANGANI INPUT MANUAL DARI MANAGER / SUPERADMIN
     */
    public function store(Request $request)
    {
        $request->validate([
            'task_name'    => 'required|string|max:255',
            'type'         => 'required|in:weekly,monthly',
            'target_day'   => 'nullable|string',
            'target_month' => 'nullable|string',
        ]);

        HkSpecialProject::create([
            'task_name'    => $request->task_name,
            'type'         => $request->type,
            'target_day'   => $request->type === 'weekly' ? $request->target_day : null,
            'target_month' => $request->type === 'monthly' ? $request->target_month : null,
            'status'       => 'pending'
        ]);

        return redirect()->back()->with('success', 'Tugas Proyek Sampingan baru berhasil dirilis ke sistem!');
    }

    /**
     * Staff mengambil proyek sampingan yang berstatus pending (Upload Foto Before)
     */
    public function startProject(Request $request, $id)
    {
        $request->validate([
            'image_before' => 'required|image|mimes:jpeg,png,jpg|max:4096', // Max 4MB
        ]);

        $project = HkSpecialProject::findOrFail($id);

        if ($project->status !== 'pending') {
            return redirect()->back()->with('error', 'Project ini sudah diambil atau selesai.');
        }

        // Proses simpan gambar before ke dalam folder local storage
        if ($request->hasFile('image_before')) {
            $path = $request->file('image_before')->store('special_projects/before', 'public');
            $project->image_before = $path;
        }

        $project->assigned_to = Auth::id(); // Mengunci staff yang sedang login saat ini
        $project->started_at = now();
        $project->status = 'progress';
        $project->save();

        return redirect()->back()->with('success', 'Project berhasil diambil! Selamat bekerja, status: In Progress.');
    }

    /**
     * Staff menyelesaikan proyek yang sedang dikerjakan (Upload Foto After + Deteksi Roster Otomatis)
     */
    public function completeProject(Request $request, $id)
    {
        $request->validate([
            'image_after' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'notes'       => 'nullable|string'
        ]);

        $project = HkSpecialProject::findOrFail($id);

        if ($project->status !== 'progress') {
            return redirect()->back()->with('error', 'Project harus dimulai terlebih dahulu sebelum diselesaikan.');
        }

        // Pastikan hanya orang yang mengambil yang bisa menyelesaikan
        if ($project->assigned_to !== Auth::id()) {
            return redirect()->back()->with('error', 'Hanya staff yang mengambil project ini yang dapat menyelesaikannya.');
        }

        // ================= LOGIK COCOKKAN INTEGRASI KE DATA HK ROSTER =================
        $todayRoster = HkRoster::where('user_id', Auth::id())
            ->whereDate('date', now()->toDateString())
            ->first();

        // Ambil data shift aktual dari db hk_rosters ('morning', 'evening', dsb). Jika tidak ada set default ke 'morning'.
        $currentShift = $todayRoster ? $todayRoster->shift : 'morning';

        // Proses simpan gambar after ke folder local storage
        if ($request->hasFile('image_after')) {
            $path = $request->file('image_after')->store('special_projects/after', 'public');
            $project->image_after = $path;
        }

        $project->notes = $request->notes;
        $project->executing_shift = $currentShift; // Menyimpan string shift otomatis dari db roster Anda
        $project->completed_at = now();
        $project->status = 'cleaned';
        $project->save();

        return redirect()->back()->with('success', 'Kerja bagus! Proyek sampingan selesai dan tercatat pada shift ' . strtoupper($currentShift) . ' sesuai jadwal roster Anda.');
    }
}