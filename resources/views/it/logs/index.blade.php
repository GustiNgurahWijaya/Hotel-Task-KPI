<x-app-layout>
    <div class="py-8 px-6" x-data="{ open: false }">
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-800">System Logs</h2>
                <p class="text-xs text-slate-400">Monitoring incident & network events</p>
            </div>
            <button @click="open = true" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700 transition shadow-sm">
                + Add Incident Log
            </button>
        </div>

        <div x-show="open" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" x-cloak>
            <div @click.away="open = false" class="bg-white p-6 rounded-2xl w-full max-w-md shadow-xl border border-slate-100">
                <h3 class="font-bold text-slate-800 mb-4">Report New Incident</h3>
                <form action="{{ route('it.logs.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="text-[10px] font-bold text-slate-400 uppercase">Title</label>
                        <input type="text" name="title" placeholder="e.g. Printer Offline Lobi" required class="w-full mt-1 border border-slate-200 rounded-lg p-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div class="mb-3">
                        <label class="text-[10px] font-bold text-slate-400 uppercase">Description</label>
                        <textarea name="description" placeholder="Detail masalah yang terjadi..." required class="w-full mt-1 border border-slate-200 rounded-lg p-2 text-sm h-24 focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                    </div>
                    <div class="mb-6">
                        <label class="text-[10px] font-bold text-slate-400 uppercase">Impact Level</label>
                        <select name="impact_level" class="w-full mt-1 border border-slate-200 rounded-lg p-2 text-sm outline-none">
                            <option value="Low">Low (Minor/Normal)</option>
                            <option value="Medium">Medium (Perlu segera)</option>
                            <option value="High">High (Kritis/Total down)</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="open = false" class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-slate-600">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700">Save Incident</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-400 uppercase text-[10px]">
                        <tr>
                            <th class="p-4">Reported At</th>
                            <th class="p-4">Title</th>
                            <th class="p-4">Description</th>
                            <th class="p-4 text-center">Impact</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 text-slate-500 font-medium">
                                {{ \Carbon\Carbon::parse($log->reported_at)->format('d M Y') }}
                                <span class="block text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($log->reported_at)->format('H:i') }}</span>
                            </td>
                            <td class="p-4 font-bold text-slate-700">{{ $log->title }}</td>
                            <td class="p-4 text-slate-600 max-w-md">{{ $log->description }}</td>
                            <td class="p-4 text-center">
                                @php
                                    $color = match($log->impact_level) {
                                        'High' => 'bg-red-100 text-red-600',
                                        'Medium' => 'bg-amber-100 text-amber-600',
                                        default => 'bg-blue-100 text-blue-600'
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full {{ $color }} text-[10px] font-bold uppercase tracking-wider">
                                    {{ $log->impact_level }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-slate-400 text-xs">Belum ada data incident log.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>