<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\DailyTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\TasksExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class ITTaskController extends Controller
{
    /**
     * Menampilkan daftar tasks berdasarkan type
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'checklist');
        $tasks = DailyTask::where('type', $type)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('it.tasks.index', compact('tasks', 'type'));
    }

    /**
     * Menyimpan task baru dengan lokasi dan rencana kerja
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'         => 'required|in:checklist,activity,action_plan',
            'task'         => 'required|string|max:255',
            'location'     => 'nullable|string|max:255',
            'planned_date' => 'nullable|date',
            'photo_before' => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        $data['due_date'] = now();
        $data['status']   = 'pending';
        $data['checked_by'] = Auth::user()->name; // Mencatat siapa yang membuat

        if ($request->hasFile('photo_before')) {
            $data['photo_before'] = $request->file('photo_before')->store('tasks/before', 'public');
        }

        DailyTask::create($data);

        return redirect()->back()->with('success', 'Task berhasil dibuat!');
    }

    /**
     * Update task (Mark Done + Upload After Photo)
     */
    public function update(Request $request, $id)
    {
        $task = DailyTask::findOrFail($id);

        $request->validate([
            'photo_after'     => 'nullable|image|max:2048',
            'status'          => 'required|in:pending,in_progress,completed',
            'completion_date' => 'nullable|date',
        ]);

        $updateData = ['status' => $request->status];

        if ($request->hasFile('photo_after')) {
            if ($task->photo_after) {
                Storage::disk('public')->delete($task->photo_after);
            }
            $updateData['photo_after'] = $request->file('photo_after')->store('tasks/after', 'public');
        }

        if ($request->status === 'completed') {
            $updateData['completed_at'] = now();
            $updateData['completion_date'] = $request->completion_date ?? now();
        }

        $task->update($updateData);

        return redirect()->back()->with('success', 'Task diperbarui!');
    }

    /**
     * Export laporan ke Excel
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'checklist');
        return Excel::download(new TasksExport($type), 'Report_' . $type . '_' . now()->format('Y-m-d') . '.xlsx');
    }
}
