<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Inisialisasi Query dasar
        $taskQuery = Task::query();
        $userQuery = User::query();

        // 2. Filter untuk Manager (bukan Superadmin)
        if ($user->role !== 'superadmin') {
            $taskQuery->where('department', $user->department);
            $userQuery->where('department', $user->department);
        }

        // 3. Mengumpulkan semua variabel yang dibutuhkan View
        $data = [
            'activeTasks'      => $taskQuery->where('status', 'in_progress')->count(),
            'totalStaff'       => $userQuery->count(),
            'totalCompleted'   => (clone $taskQuery)->where('status', 'completed')->count(),
            'pending'          => (clone $taskQuery)->where('status', 'pending')->count(),
            'statsByDept'      => $this->getStatsByDepartment(),
            'recentCompletedTasks' => (clone $taskQuery)->where('status', 'completed')->latest()->take(10)->get(),
            'staffPerformance' => \App\Models\User::where('role', 'staff')
                ->when($user->role !== 'superadmin', fn($q) => $q->where('department', $user->department))
                ->withCount(['tasks' => function ($q) {
                    $q->where('status', 'completed');
                }])->get(),
        ];

        return view('dashboard', $data);
    }

    private function getStatsByDepartment()
    {
        if (Auth::user()->role !== 'superadmin') return [];

        // Pastikan array ini sama dengan isi enum di migration!
        $departments = ['IT', 'HK', 'ENG', 'ACCT', 'FO', 'SPA', 'REST', 'HR'];
        $stats = [];

        foreach ($departments as $dept) {
            $stats[$dept] = [
                'total'    => Task::where('department', $dept)->count(),
                'pending'  => Task::where('department', $dept)->where('status', 'pending')->count(),
                'progress' => Task::where('department', $dept)->where('status', 'in_progress')->count(), // Perubahan di sini
            ];
        }
        return $stats;
    }
}
