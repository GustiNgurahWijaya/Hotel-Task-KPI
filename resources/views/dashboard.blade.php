<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
                <h2 class="font-serif font-semibold text-2xl text-slate-800">Overview Analytics</h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Pantauan performa operasional real-time.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-8 w-full space-y-8">
        
        <!-- HEADER DASHBOARD -->
        <div class="bg-slate-900 rounded-2xl p-8 sm:p-10 text-white shadow-2xl relative overflow-hidden">
            <h1 class="text-3xl font-serif font-semibold">Om Swastiastu, {{ Auth::user()->name }}</h1>
            <p class="text-slate-400 text-sm mt-2 max-w-xl">
                Sistem manajemen tugas Arya Villas. Anda masuk sebagai <span class="text-amber-400 font-bold capitalize">{{ Auth::user()->role }}</span>.
            </p>
            <div class="mt-6">
                <a href="{{ route('tasks.index') }}" class="bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 font-bold px-6 py-3 rounded-xl text-sm transition-all hover:scale-[1.02]">
                    Kelola Tugas Hari Ini →
                </a>
            </div>
        </div>

        <!-- STATISTIK UTAMA -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach([['Active Tasks', $activeTasks], ['Completed', $totalCompleted], ['Pending', $pending], ['Total Staff', $totalStaff]] as $stat)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">{{ $stat[0] }}</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $stat[1] }}</h3>
            </div>
            @endforeach
        </div>

        <!-- WORKLOAD DISTRIBUTION -->
        @if(Auth::user()->role === 'superadmin')
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-serif font-semibold text-lg mb-6">Department Workload Distribution</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($statsByDept as $dept => $stat)
                <div class="space-y-2">
                    <div class="flex justify-between text-xs font-bold">
                        <span class="text-slate-600">{{ $dept }}</span>
                        <span class="text-slate-400">{{ $stat['progress'] }} Active Tasks</span>
                    </div>
                    <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500 transition-all duration-500" 
                             style="width: {{ $stat['total'] > 0 ? ($stat['progress'] / $stat['total'] * 100) : 0 }}%">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- LIVE STAFF KPI & RECENT COMPLETION -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
            <h3 class="font-serif font-semibold text-lg mb-4">
                {{ Auth::user()->role === 'superadmin' ? 'Global Staff Performance' : 'Team Performance' }}
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-slate-400 uppercase text-[10px]">
                        <tr>
                            <th class="py-3 text-left">Staff Name</th>
                            <th class="py-3 text-left">Dept</th>
                            <th class="py-3 text-center">Completed Tasks</th>
                            <th class="py-3 text-right">KPI Points (Est)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($staffPerformance as $staff)
                        <tr>
                            <td class="py-4 font-bold text-slate-700">{{ $staff->name }}</td>
                            <td class="py-4 text-slate-500">{{ $staff->department }}</td>
                            <td class="py-4 text-center font-bold text-green-600">{{ $staff->tasks_count }}</td>
                            <td class="py-4 text-right font-mono font-semibold">{{ $staff->tasks_count * 10 }} pts</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>