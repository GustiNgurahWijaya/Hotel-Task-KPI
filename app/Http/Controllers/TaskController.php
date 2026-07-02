<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Menampilkan daftar tugas berdasarkan departemen user login.
     */
    public function index()
    {
    // Jika yang login adalah superadmin, ambil SEMUA tugas dari semua departemen
    if (Auth::user()->role === 'superadmin') {
        $tasks = Task::with('assignee')->latest()->get();
    } else {
        // Jika staff/manager biasa, hanya ambil tugas yang sesuai dengan departemennya sendiri
        $tasks = Task::with('assignee')
            ->where('department', Auth::user()->department)
            ->latest()
            ->get();
    }

    // Ambil data pendukung lainnya untuk dilempar ke view dashboard
    return view('tasks.index', compact('tasks'));
}

    /**
     * Menyimpan tugas baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department' => 'required|in:IT,HK,ENG,ACCT,FO,SPA,REST,HR',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'department' => $request->department,
            'priority' => $request->priority,
            'created_by' => Auth::id(), // Diambil dari ID user yang sedang login
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    /**
     * Memperbarui status tugas sekaligus mencatat timestamp untuk KPI.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,canceled'
        ]);

        $updateData = ['status' => $request->status];

        // LOGIKA KPI 1: Saat staf mengubah status menjadi 'In Progress'
        if ($request->status === 'in_progress') {
            if (!$task->accepted_at) {
                $updateData['accepted_at'] = now(); // Catat waktu respon (Response Time)
            }
            $updateData['assigned_to'] = Auth::id(); // Otomatis set staf pengerja ke user yang login
        }

        // LOGIKA KPI 2: Saat tugas dinyatakan selesai 'Completed'
        if ($request->status === 'completed') {
            $updateData['completed_at'] = now(); // Catat waktu selesai (Resolution Time)
            
            // Antisipasi jika dari pending langsung di-klik completed
            if (!$task->accepted_at) {
                $updateData['accepted_at'] = now();
            }
            if (!$task->assigned_to) {
                $updateData['assigned_to'] = Auth::id();
            }
        }

        $task->update($updateData);

        return redirect()->back()->with('success', 'Status tugas berhasil diperbarui!');
    }
}