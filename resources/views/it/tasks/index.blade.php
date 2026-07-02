<x-app-layout>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <div class="py-8 px-6" x-data="{ 
        tab: '{{ request()->get('type', 'checklist') }}', 
        openModal: false, 
        updateModal: false, 
        currentTaskId: null 
    }">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-800">IT Operational Management</h2>
                <p class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">{{ ucfirst(request()->get('type', 'checklist')) }}</p>
            </div>
            <div class="flex gap-2">
                <form action="{{ route('it.tasks.export') }}" method="GET" class="flex items-center gap-2">
                    <input type="hidden" name="type" :value="tab">
                    <input type="date" name="start_date" class="border-slate-200 rounded-lg text-xs p-2" required>
                    <input type="date" name="end_date" class="border-slate-200 rounded-lg text-xs p-2" required>
                    <button type="submit" class="bg-emerald-600 text-white font-bold px-4 py-2 rounded-lg text-xs shadow-sm hover:bg-emerald-700 transition">
                        Export Excel
                    </button>
                </form>
                <button @click="openModal = true"
                    :class="tab === 'action_plan' ? 'bg-emerald-600' : 'bg-indigo-600'"
                    class="text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm transition">
                    + New Task
                </button>
            </div>
        </div>

        <div class="flex gap-6 mb-6 border-b border-slate-200">
            @foreach(['checklist', 'activity', 'action_plan'] as $t)
            <a href="?type={{ $t }}" class="pb-2 font-bold text-xs uppercase transition {{ request()->get('type', 'checklist') == $t ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-400 hover:text-slate-600' }}">
                {{ str_replace('_', ' ', $t) }}
            </a>
            @endforeach
        </div>

        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak>
            <div @click.away="openModal = false" class="bg-white p-6 rounded-2xl w-full max-w-sm shadow-xl">
                <h3 class="font-bold mb-4" x-text="'Create New ' + tab.charAt(0).toUpperCase() + tab.slice(1).replace('_', ' ')"></h3>

                <form action="{{ route('it.tasks.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" :value="tab">

                    <input type="text" name="task" placeholder="Task Description..." required class="w-full mb-3 border rounded-lg p-2 text-sm">
                    <input type="text" name="location" placeholder="Location (e.g. Villa 01)" class="w-full mb-3 border rounded-lg p-2 text-sm">

                    <template x-if="tab === 'action_plan'">
                        <div class="mb-3">
                            <label class="text-[10px] text-slate-400 uppercase font-bold">Planned Date</label>
                            <input type="date" name="planned_date" class="w-full border rounded-lg p-2 text-sm">
                        </div>
                    </template>

                    <template x-if="tab === 'checklist'">
                        <div class="mb-3 p-2 bg-blue-50 text-[10px] text-blue-600 rounded">
                            Pastikan perangkat dalam kondisi bersih sebelum dicek.
                        </div>
                    </template>

                    <label class="text-[10px] text-slate-400 uppercase font-bold">Photo Before</label>
                    <input type="file" name="photo_before" accept="image/*" class="w-full mb-6 text-xs">

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="openModal = false" class="text-xs text-slate-400">Cancel</button>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs">Save Task</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="updateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak>
            <div @click.away="updateModal = false" class="bg-white p-6 rounded-2xl w-full max-w-sm shadow-xl">
                <h3 class="font-bold mb-4">Complete Task</h3>
                <form :action="'/it/tasks/' + currentTaskId" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="completed">
                    <label class="text-[10px] text-slate-400 uppercase font-bold">Upload Photo After</label>
                    <input type="file" name="photo_after" accept="image/*" class="w-full mb-6 text-xs">
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="updateModal = false" class="text-xs text-slate-400">Cancel</button>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg text-xs">Finish Task</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-slate-400 text-[10px] uppercase text-left">
                        <th class="p-2">Date</th>
                        <th class="p-2">Task / Location</th>
                        <th class="p-2 text-center">Photos</th>
                        <th class="p-2 text-center">Planned Date</th>
                        <th class="p-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($tasks as $task)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-2 text-slate-500 text-xs">{{ \Carbon\Carbon::parse($task->due_date)->format('d M') }}</td>
                        <td class="p-2">
                            <span class="font-medium text-slate-700 block">{{ $task->task }}</span>
                            @if($task->location) <span class="text-[10px] text-indigo-500 font-bold">📍 {{ $task->location }}</span> @endif
                        </td>
                        <td class="p-2 flex gap-2 items-center justify-center">
                            @if($task->photo_before)
                            <a href="{{ asset('storage/'.$task->photo_before) }}" target="_blank"><img src="{{ asset('storage/'.$task->photo_before) }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200"></a>
                            @else
                            <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-[10px] text-slate-300">No</div>
                            @endif
                            @if($task->photo_after)
                            <a href="{{ asset('storage/'.$task->photo_after) }}" target="_blank"><img src="{{ asset('storage/'.$task->photo_after) }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200"></a>
                            @else
                            <div class="w-10 h-10 bg-slate-100 rounded-lg border border-dashed border-slate-200"></div>
                            @endif
                        </td>
                        <td class="p-2 items-center justify-center">
                            @if($task->type == 'action_plan' && $task->planned_date)
                            <span class="text-[10px] items-center justify-center text-orange-500 block">📅 {{ \Carbon\Carbon::parse($task->planned_date)->format('d M Y') }}</span>
                            @endif
                        </td>
                        <td class="p-2 items-center justify-center">
                            @if($task->status === 'completed')
                            <div class="text-[10px] text-green-600 font-bold">✓ Done</div>
                            <div class="text-[9px] text-slate-400">{{ $task->completed_at ? $task->completed_at->format('d M H:i') : '' }}</div>
                            @else
                            <button @click="updateModal = true; currentTaskId = {{ $task->id }}" class="px-2 py-1 rounded-full text-[10px] bg-amber-100 text-amber-600 font-bold transition">Mark Done</button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-400 text-xs">No tasks found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $tasks->appends(['type' => request()->get('type')])->links() }}</div>
        </div>
    </div>
</x-app-layout>