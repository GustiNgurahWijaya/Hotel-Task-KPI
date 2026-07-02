<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 selection:bg-transparent">
            <div>
                <h2 class="font-serif font-semibold text-2xl text-slate-800 leading-tight">
                    Daily Operations Dashboard
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Pusat kendali tugas, pembagian beban kerja, dan pelacakan SLA operasional.</p>
            </div>
            
            <button onclick="toggleTaskModal()" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm shadow-md shadow-amber-500/10 transition active:scale-[0.98]">
                + Buat Order Tugas Baru
            </button>
        </div>
    </x-slot>

    <div class="py-6 w-full space-y-8">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl shadow-sm text-sm flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ session('success') }}
            </div>
        @endif

        <!-- ================= PANEL INFORMASI AKUN & HAK AKSES ================= -->
        <div class="bg-slate-900 rounded-2xl overflow-hidden shadow-xl border border-slate-800 relative group w-full">
            <div class="absolute top-0 right-0 w-96 h-96 bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="p-6 sm:p-8 relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="space-y-1">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400 bg-amber-400/10 px-2.5 py-1 rounded-md">Gatekeeper System</span>
                    <h3 class="text-xl font-serif font-semibold text-white pt-2">Zona Kerja: Sektor {{ Auth::user()->department }}</h3>
                    <p class="text-slate-400 text-xs max-w-2xl">
                        Berdasarkan kebijakan sistem, akun Anda dengan level <span class="text-white font-bold capitalize">{{ Auth::user()->role }}</span> dialokasikan secara spesifik. Modul eksternal yang di luar otoritas departemen Anda otomatis disembunyikan untuk menjaga validitas data.
                    </p>
                </div>
                <div class="bg-slate-800 border border-slate-700 px-4 py-2.5 rounded-xl text-right shrink-0">
                    <span class="text-[10px] font-bold text-slate-500 block uppercase">Otoritas Opsi</span>
                    <span class="text-xs font-bold text-amber-400 capitalize">{{ Auth::user()->role === 'superadmin' ? 'Akses Global (All Dept)' : 'Terbuka Terbatas' }}</span>
                </div>
            </div>
        </div>

        <!-- ================= KARTU SEKTOR DEPARTEMEN MANDIRI (DASHBOARD SYNC) ================= -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
            
            <!-- 1. SEKTOR HOUSEKEEPING (HK) -->
            @if(Auth::user()->role === 'superadmin' || Auth::user()->department === 'DM' || Auth::user()->department === 'HK')
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col justify-between group hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-amber-500/10 text-amber-600 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-serif font-bold text-slate-800 text-lg">Housekeeping (HK)</h4>
                            <p class="text-[11px] text-slate-400 font-medium">Modul Aktivitas Kamar & Inventaris</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 bg-amber-400 text-slate-950 rounded-lg shadow-sm">
                        {{ $tasks->where('department', 'HK')->where('status', '!=', 'completed')->count() }} Active
                    </span>
                </div>
                <div class="p-6 space-y-3.5 flex-1">
                    <div class="flex justify-between items-center text-xs text-slate-600 border-b border-slate-100 pb-2">
                        <span class="font-medium">● Room Attendance Logs</span>
                        <span class="font-bold text-slate-400">Ready</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-600 border-b border-slate-100 pb-2">
                        <span class="font-medium">● Public Area Daily Activity</span>
                        <span class="font-bold text-slate-400">Ready</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-600">
                        <span class="font-medium">● Linen & Amenities Inventory</span>
                        <span class="font-bold text-indigo-600">Sync Databank</span>
                    </div>
                </div>
                <div class="p-4 bg-slate-50/50 border-t border-slate-100">
                    <button onclick="filterDepartment('HK')" class="w-full text-center py-2 bg-white border border-slate-200 text-slate-700 hover:text-slate-950 font-bold rounded-xl text-xs shadow-sm hover:bg-slate-50 transition">
                        Buka Manajemen HK →
                    </button>
                </div>
            </div>
            @endif

            <!-- 2. SEKTOR INFORMATION TECHNOLOGY (IT) -->
            @if(Auth::user()->role === 'superadmin' || Auth::user()->department === 'DM' || Auth::user()->department === 'IT')
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col justify-between group hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-indigo-500/10 text-indigo-600 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-serif font-bold text-slate-800 text-lg">Information Technology</h4>
                            <p class="text-[11px] text-slate-400 font-medium">Infrastruktur Jaringan & Server Node</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 bg-indigo-600 text-white rounded-lg shadow-sm">
                        {{ $tasks->where('department', 'IT')->where('status', '!=', 'completed')->count() }} Active
                    </span>
                </div>
                <div class="p-6 space-y-3.5 flex-1">
                    <div class="flex justify-between items-center text-xs text-slate-600 border-b border-slate-100 pb-2">
                        <span class="font-medium">● Network Nodes (Ruijie/Mikrotik)</span>
                        <span class="font-bold text-emerald-600">Online</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-600 border-b border-slate-100 pb-2">
                        <span class="font-medium">● VLAN Segments & Gateway Layout</span>
                        <span class="font-bold text-slate-400">Secured</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-600">
                        <span class="font-medium">● Virtualization (Proxmox/Docker)</span>
                        <span class="font-bold text-slate-400">Normal</span>
                    </div>
                </div>
                <div class="p-4 bg-slate-50/50 border-t border-slate-100">
                    <button onclick="filterDepartment('IT')" class="w-full text-center py-2 bg-white border border-slate-200 text-slate-700 hover:text-slate-950 font-bold rounded-xl text-xs shadow-sm hover:bg-slate-50 transition">
                        Buka Panel Kontrol IT →
                    </button>
                </div>
            </div>
            @endif

            <!-- 3. SEKTOR ENGINEERING (ENG) -->
            @if(Auth::user()->role === 'superadmin' || Auth::user()->department === 'DM' || Auth::user()->department === 'ENG')
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col justify-between group hover:-translate-y-1 hover:shadow-md transition-all duration-300">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-rose-500/10 text-rose-600 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-serif font-bold text-slate-800 text-lg">Engineering (ENG)</h4>
                            <p class="text-[11px] text-slate-400 font-medium">Preventive Maintenance & Perbaikan Properti</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 bg-rose-600 text-white rounded-lg shadow-sm">
                        {{ $tasks->where('department', 'ENG')->where('status', '!=', 'completed')->count() }} Active
                    </span>
                </div>
                <div class="p-6 space-y-3.5 flex-1">
                    <div class="flex justify-between items-center text-xs text-slate-600 border-b border-slate-100 pb-2">
                        <span class="font-medium">● Preventive Mechanical / Electrical</span>
                        <span class="font-bold text-slate-400">Scheduled</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-600 border-b border-slate-100 pb-2">
                        <span class="font-medium">● Civil & Villa Structure Maintenance</span>
                        <span class="font-bold text-slate-400">Normal</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-600">
                        <span class="font-medium">● Water Treatment & Pool Checks</span>
                        <span class="font-bold text-emerald-600">Safe</span>
                    </div>
                </div>
                <div class="p-4 bg-slate-50/50 border-t border-slate-100">
                    <button onclick="filterDepartment('ENG')" class="w-full text-center py-2 bg-white border border-slate-200 text-slate-700 hover:text-slate-950 font-bold rounded-xl text-xs shadow-sm hover:bg-slate-50 transition">
                        Buka Laporan ENG →
                    </button>
                </div>
            </div>
            @endif
        </div>

        <!-- ================= ANTRIAN DETAIL TABEL TUGAS (SEKIAN DI-FILTER) ================= -->
        <div id="queue-section" class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/60 w-full transition-all duration-300">
            <div class="p-5 border-b border-slate-100 bg-slate-50/40 flex justify-between items-center">
                <div>
                    <h3 id="table-title" class="font-serif font-semibold text-lg text-slate-800">Antrean Kerja Komparatif (All Departments)</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Daftar manifestasi tiket pekerjaan aktif properti.</p>
                </div>
                <button onclick="resetTableFilter()" class="text-xs font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition">
                    Tampilkan Semua Antrean
                </button>
            </div>
            <div class="p-2 text-gray-900 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/20 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4 w-5/12">Detail Pekerjaan</th>
                            <th class="px-6 py-4 text-center w-1/12">Dept</th>
                            <th class="px-6 py-4 text-center w-1/12">Prioritas</th>
                            <th class="px-6 py-4 text-center w-1/12">Status</th>
                            <th class="px-6 py-4 w-2/12">Dikerjakan Oleh</th>
                            <th class="px-6 py-4 text-center w-2/12">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody id="task-table-body" class="divide-y divide-slate-100 text-sm">
                        @forelse($tasks as $task)
                            <tr class="task-row hover:bg-slate-50/50 transition duration-150" data-dept="{{ $task->department }}">
                                <td class="px-6 py-4.5">
                                    <div class="font-semibold text-slate-800 text-base tracking-tight">{{ $task->title }}</div>
                                    <div class="text-slate-400 text-xs mt-1 leading-relaxed">{{ $task->description ?? 'Tidak ada deskripsi tambahan.' }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium mt-2.5 flex items-center gap-1.5">
                                        <span class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">Oleh: {{ $task->creator->name }}</span>
                                        <span>•</span>
                                        <span>{{ $task->created_at->format('d M H:i') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4.5 text-center">
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 border border-slate-200/60 text-slate-700 rounded-md font-bold text-xs tracking-wide">{{ $task->department }}</span>
                                </td>
                                <td class="px-6 py-4.5 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ $task->priority == 'urgent' ? 'bg-rose-50 text-rose-700 border border-rose-100' : '' }}
                                        {{ $task->priority == 'high' ? 'bg-orange-50 text-orange-700 border border-orange-100' : '' }}
                                        {{ $task->priority == 'medium' ? 'bg-sky-50 text-sky-700 border border-sky-100' : '' }}
                                        {{ $task->priority == 'low' ? 'bg-slate-100 text-slate-600' : '' }}
                                    ">
                                        {{ $task->priority }}
                                    </span>
                                </td>
                                <td class="px-6 py-4.5 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-xs font-semibold capitalize tracking-wide
                                        {{ $task->status == 'pending' ? 'text-amber-600 bg-amber-50/70' : '' }}
                                        {{ $task->status == 'in_progress' ? 'text-indigo-600 bg-indigo-50/70' : '' }}
                                        {{ $task->status == 'completed' ? 'text-emerald-600 bg-emerald-50/70' : '' }}
                                        {{ $task->status == 'canceled' ? 'text-slate-400 bg-slate-100' : '' }}
                                    ">
                                        {{ str_replace('_', ' ', $task->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4.5 text-slate-700 font-medium">
                                    @if($task->assignee)
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold flex items-center justify-center border border-slate-200">
                                                {{ strtoupper(substr($task->assignee->name, 0, 2)) }}
                                            </div>
                                            <span class="truncate max-w-[120px]">{{ $task->assignee->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum Diambil</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4.5 text-center">
                                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="text-xs font-semibold text-slate-600 border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 py-1.5 pl-3 pr-8 cursor-pointer bg-slate-50/50">
                                            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="canceled" {{ $task->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr id="no-task-row">
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30 rounded-b-2xl">
                                    Belum ada catatan pekerjaan harian masuk di departemen Anda saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Pop-up: Tambah Task Baru -->
    <div id="taskModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden border border-slate-100 transform scale-95 transition-all">
            <div class="bg-slate-50 px-6 py-4.5 border-b border-slate-100 flex justify-between items-center selection:bg-transparent">
                <div>
                    <h3 class="text-lg font-serif font-semibold text-slate-800">Buat Pekerjaan Baru</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Delegasikan tugas harian ke tim terkait.</p>
                </div>
                <button onclick="toggleTaskModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-200/50 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('tasks.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Pekerjaan / Kendala</label>
                    <input type="text" name="title" placeholder="Contoh: Perbaikan Router Wifi Villa 10" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-4" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Masalah (Opsional)</label>
                    <textarea name="description" rows="3" placeholder="Detail area kerusakan atau instruksi tambahan..." class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-4"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Dept Tujuan</label>
                        <select name="department" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-3 bg-white cursor-pointer">
                            <option value="IT">IT</option>
                            <option value="HK">Housekeeping</option>
                            <option value="ENG">Engineering</option>
                            <option value="FO">Front Office</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Prioritas</label>
                        <select name="priority" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-3 bg-white cursor-pointer">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100">
                    <button type="button" onclick="toggleTaskModal()" class="px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md shadow-indigo-600/10 transition active:scale-[0.98]">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= JAVASCRIPT CONTROL FILTER DROPDOWN INTERAKTIF ================= -->
    <script>
        function toggleTaskModal() {
            const modal = document.getElementById('taskModal');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function filterDepartment(dept) {
            // Mengubah judul tabel agar dinamis mengikuti tombol modul yang ditekan
            const titleEl = document.getElementById('table-title');
            titleEl.innerText = `Daftar Antrean Tugas: Sektor ${dept}`;

            const rows = document.querySelectorAll('.task-row');
            let foundCount = 0;

            rows.forEach(row => {
                if (row.getAttribute('data-dept') === dept) {
                    row.style.display = '';
                    foundCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Auto-scroll halus langsung menuju bagian tabel antrean kerja agar interaktif
            document.getElementById('queue-section').scrollIntoView({ behavior: 'smooth' });

            handleEmptyRowMessage(foundCount, dept);
        }

        function resetTableFilter() {
            document.getElementById('table-title').innerText = "Antrean Kerja Komparatif (All Departments)";
            const rows = document.querySelectorAll('.task-row');
            rows.forEach(row => row.style.display = '');
            
            const noTaskRow = document.getElementById('no-task-row');
            if (noTaskRow) noTaskRow.style.display = 'none';
        }

        function handleEmptyRowMessage(count, dept) {
            const noTaskRow = document.getElementById('no-task-row');
            if (count === 0) {
                if (!noTaskRow) {
                    const tbody = document.getElementById('task-table-body');
                    const emptyRow = document.createElement('tr');
                    emptyRow.id = 'no-task-row';
                    emptyRow.innerHTML = `<td colspan="6" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30 rounded-b-2xl">Belum ada catatan pekerjaan harian masuk khusus untuk sektor ${dept}.</td>`;
                    tbody.appendChild(emptyRow);
                } else {
                    noTaskRow.style.display = '';
                }
            } else if (noTaskRow) {
                noTaskRow.style.display = 'none';
            }
        }
    </script>
</x-app-layout>