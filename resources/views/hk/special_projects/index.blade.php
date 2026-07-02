<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-col md:flex-row justify-between items-start md:items-center gap-4 selection:bg-transparent">
            <div>
                <h2 class="font-serif font-semibold text-xl md:text-2xl text-slate-800 leading-tight">
                    HK Special Project Management
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Sistem monitoring proyek sampingan berkala (Weekly & Monthly Tasks) tim Housekeeping Arya Villas.</p>
            </div>
            
            {{-- Tombol Responsif: Full-width di HP, Auto di Desktop --}}
            @if(Auth::user()->role === 'superadmin' || Auth::user()->role === 'manager')
            <button onclick="toggleCreateModal()" class="w-full md:w-auto bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm shadow-md transition active:scale-[0.98]">
                + Tambah Tugas Proyek
            </button>
            @endif
        </div>
    </x-slot>

    <div class="py-4 md:py-6 w-full space-y-4 md:space-y-6">
        
        {{-- PANEL FILTER DASHBOARD (Perbaikan Grid: 1 Kolom di HP, 4 Kolom di Laptop) --}}
        <div class="bg-white p-4 rounded-2xl border border-slate-200/60 shadow-sm mx-2 md:mx-0">
            <form action="{{ route('hk.special_projects.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                <div>
                    <label class="block text-2xs font-bold uppercase text-slate-400 mb-1">Periode Waktu</label>
                    <select name="period" class="w-full text-xs rounded-xl border-slate-200 focus:ring-amber-500 font-semibold text-slate-700">
                        <option value="">Semua Waktu</option>
                        <option value="weekly" {{ request('period') == 'weekly' ? 'selected' : '' }}>Semasa Minggu Ini</option>
                        <option value="monthly" {{ request('period') == 'monthly' ? 'selected' : '' }}>Semasa Bulan Ini</option>
                    </select>
                </div>
                <div>
                    <label class="block text-2xs font-bold uppercase text-slate-400 mb-1">Tipe Project</label>
                    <select name="type" class="w-full text-xs rounded-xl border-slate-200 focus:ring-amber-500 font-semibold text-slate-700">
                        <option value="">Semua Tipe</option>
                        <option value="weekly" {{ request('type') == 'weekly' ? 'selected' : '' }}>Weekly Task (Mingguan)</option>
                        <option value="monthly" {{ request('type') == 'monthly' ? 'selected' : '' }}>Monthly Task (Bulanan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-2xs font-bold uppercase text-slate-400 mb-1">Personil HK Staff</label>
                    <select name="user_id" class="w-full text-xs rounded-xl border-slate-200 focus:ring-amber-500 font-semibold text-slate-700">
                        <option value="">Semua Anggota Tim</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 items-end pt-2 md:pt-0">
                    <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded-xl text-xs transition h-10">
                        Filter
                    </button>
                    <a href="{{ route('hk.special_projects.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2 px-3 rounded-xl text-xs transition text-center flex items-center justify-center h-10">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- STATUS MESSAGES --}}
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm mx-2 md:mx-0">
                {{ session('success') }}
            </div>
        @endif

        {{-- MAIN DATA TABLE WITH HORIZONTAL SCROLL FOR MOBILE --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200/60 w-full overflow-hidden mx-2 md:mx-0">
            <div class="overflow-x-auto w-full no-scrollbar">
                <table class="w-full text-left border-collapse min-w-[900px] md:min-w-full">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-4 md:px-6 py-4 w-4/12">Nama Project / Deskripsi Kerja</th>
                            <th class="px-2 py-4 text-center w-2/12">Target Jadwal (Excel)</th>
                            <th class="px-2 py-4 text-center w-1/12">Status</th>
                            <th class="px-4 py-4 w-2/12">Bukti Visual</th>
                            <th class="px-4 py-4 w-2/12">Eksekutor & Shift</th>
                            <th class="px-4 py-4 text-center w-1/12">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($projects as $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 md:px-6 py-4">
                                <span class="font-serif font-bold text-slate-800 text-sm md:text-base block whitespace-normal break-words max-w-xs md:max-w-none">{{ $item->task_name }}</span>
                                
                                @if($item->status == 'cleaned' && $item->completed_at)
                                    <span class="inline-flex items-center gap-1 text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-200/60 px-2 py-0.5 rounded-md font-bold mt-1.5 whitespace-nowrap">
                                        🕒 Realisasi: {{ \Carbon\Carbon::parse($item->completed_at)->locale('id')->isoFormat('dddd, D MMMM Y | H:i') }} Wita
                                    </span>
                                @elseif($item->status == 'progress' && $item->started_at)
                                    <span class="inline-flex items-center gap-1 text-[10px] bg-amber-50 text-amber-700 border border-amber-200/60 px-2 py-0.5 rounded-md font-bold mt-1.5 whitespace-nowrap">
                                        ⏳ Diambil: {{ \Carbon\Carbon::parse($item->started_at)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                    </span>
                                @else
                                    <span class="text-2xs text-slate-400 font-medium block mt-1 italic">Belum diambil</span>
                                @endif
                            </td>
                            <td class="px-2 py-4 text-center whitespace-nowrap">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $item->type == 'monthly' ? 'bg-purple-50 text-purple-700 border-purple-100' : 'bg-blue-50 text-blue-700 border-blue-100' }}">
                                    {{ $item->type }}
                                </span>
                                <span class="block text-[10px] font-bold text-slate-500 mt-1 bg-slate-100 border border-slate-200 rounded py-0.5 px-1.5">
                                    🎯 {{ $item->type === 'weekly' ? ($item->target_day ?? 'Bebas') : ($item->target_month ?? 'Bebas') }}
                                </span>
                            </td>
                            <td class="px-2 py-4 text-center">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap
                                    {{ $item->status == 'cleaned' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : ($item->status == 'progress' ? 'bg-amber-50 text-amber-700 border border-amber-100 animate-pulse' : 'bg-slate-100 text-slate-500') }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2">
                                    <div class="text-center">
                                        @if($item->image_before)
                                            <img src="{{ asset('storage/' . $item->image_before) }}" class="w-10 h-10 md:w-12 md:h-12 object-cover rounded-lg border shadow-xs transition-transform hover:scale-150">
                                        @else
                                            <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 rounded flex items-center justify-center text-[9px] text-slate-400 border border-dashed">Bf</div>
                                        @endif
                                    </div>
                                    <div class="text-center">
                                        @if($item->image_after)
                                            <img src="{{ asset('storage/' . $item->image_after) }}" class="w-10 h-10 md:w-12 md:h-12 object-cover rounded-lg border shadow-xs transition-transform hover:scale-150">
                                        @else
                                            <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 rounded flex items-center justify-center text-[9px] text-slate-300 border border-dashed">Af</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="font-semibold text-slate-700 block text-xs truncate max-w-[120px]">{{ $item->executor->name ?? '-' }}</span>
                                @if($item->executing_shift)
                                    <span class="inline-block text-[9px] font-extrabold px-1.5 py-0.5 rounded mt-1 uppercase border 
                                        {{ in_array(strtolower($item->executing_shift), ['morning', 'pagi']) ? 'bg-orange-50 text-orange-600 border-orange-200' : 'bg-indigo-50 text-indigo-600 border-indigo-200' }}">
                                        🌅 {{ $item->executing_shift }} Shift
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-center">
                                @if($item->status == 'pending')
                                    <button onclick="openStartModal({{ $item->id }}, '{{ $item->task_name }}')" class="bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 font-bold px-3 py-1.5 rounded-lg text-xs shadow-sm transition whitespace-nowrap">
                                        Ambil Job
                                    </button>
                                @elseif($item->status == 'progress' && $item->assigned_to == Auth::id())
                                    <button onclick="openCompleteModal({{ $item->id }}, '{{ $item->task_name }}')" class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold px-3 py-1.5 rounded-lg text-xs shadow-sm transition whitespace-nowrap">
                                        Selesaikan
                                    </button>
                                @elseif($item->status == 'progress')
                                    <span class="text-xs text-slate-400 italic font-medium whitespace-nowrap">Sedang jalan</span>
                                @else
                                    <span class="text-xs text-emerald-600 font-bold whitespace-nowrap">✅ Beres</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30">Tidak ada data special project.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH TUGAS (RESPONSIF MOBILE PANEL) --}}
    @if(Auth::user()->role === 'superadmin' || Auth::user()->role === 'manager')
    <div id="createModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100 flex flex-col max-h-[90vh]">
            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="text-md font-serif font-semibold text-amber-400">Tambah Tugas Proyek Baru</h3>
                </div>
                <button onclick="toggleCreateModal()" class="text-slate-400 hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('hk.special_projects.store') }}" method="POST" class="p-6 space-y-4 bg-slate-50/50 overflow-y-auto">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama / Deskripsi Tugas</label>
                    <input type="text" name="task_name" class="w-full text-sm border-slate-200 bg-white rounded-xl py-2 px-3 focus:ring-amber-500 font-semibold text-slate-700" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kategori Durasi</label>
                    <select name="type" id="taskTypeSelect" onchange="handleTypeChange()" class="w-full text-sm border-slate-200 bg-white rounded-xl py-2 px-3 focus:ring-amber-500 font-semibold text-slate-700" required>
                        <option value="weekly">Weekly Task (Mingguan)</option>
                        <option value="monthly">Monthly Task (Bulanan)</option>
                    </select>
                </div>
                <div id="dayScheduleGroup">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Patokan Target Hari</label>
                    <select name="target_day" class="w-full text-sm border-slate-200 bg-white rounded-xl py-2 px-3 focus:ring-amber-500 font-semibold text-slate-700">
                        <option value="Monday">Monday (Senin)</option>
                        <option value="Tuesday">Tuesday (Selasa)</option>
                        <option value="Wednesday">Wednesday (Rabu)</option>
                        <option value="Thursday">Thursday (Kamis)</option>
                        <option value="Friday">Friday (Jumat)</option>
                        <option value="Saturday">Saturday (Sabtu)</option>
                        <option value="Sunday">Sunday (Minggu)</option>
                    </select>
                </div>
                <div id="monthScheduleGroup" class="hidden">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Patokan Target Bulan</label>
                    <select name="target_month" class="w-full text-sm border-slate-200 bg-white rounded-xl py-2 px-3 focus:ring-amber-500 font-semibold text-slate-700">
                        @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-2 pt-2 shrink-0">
                    <button type="button" onclick="toggleCreateModal()" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-slate-900 text-white font-bold rounded-xl text-xs shadow-md">Rilis Tugas</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- MODAL AMBIL JOB (BEFORE) --}}
    <div id="startModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100 flex flex-col">
            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center">
                <div>
                    <h3 class="text-md font-serif font-semibold text-amber-400">Upload Kondisi Awal (Before)</h3>
                    <p id="startProjectName" class="text-xs text-slate-400 font-medium truncate max-w-[200px]"></p>
                </div>
            </div>
            <form id="startForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 bg-slate-50/50">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Foto Sebelum Bersih</label>
                    <input type="file" name="image_before" accept="image/*" class="w-full text-sm border-slate-200 bg-white rounded-xl p-2 font-semibold text-slate-700" required>
                </div>
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeStartModal()" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-slate-900 text-white font-bold rounded-xl text-xs">Mulai Kerja</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL SELESAI JOB (AFTER) --}}
    <div id="completeModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100 flex flex-col">
            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center">
                <div>
                    <h3 class="text-md font-serif font-semibold text-emerald-400">Upload Hasil Akhir (After)</h3>
                    <p id="completeProjectName" class="text-xs text-slate-400 font-medium truncate max-w-[200px]"></p>
                </div>
            </div>
            <form id="completeForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 bg-slate-50/50">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Foto Hasil Akhir Kerja</label>
                    <input type="file" name="image_after" accept="image/*" class="w-full text-sm border-slate-200 bg-white rounded-xl p-2 font-semibold text-slate-700" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Catatan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: Selesai dibersihkan..." class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 focus:ring-amber-500"></textarea>
                </div>
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeCompleteModal()" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white font-bold rounded-xl text-xs shadow-md">Submit Selesai</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleTypeChange() {
            const type = document.getElementById('taskTypeSelect').value;
            const dayGroup = document.getElementById('dayScheduleGroup');
            const monthGroup = document.getElementById('monthScheduleGroup');
            if(type === 'weekly') {
                dayGroup.classList.remove('hidden');
                monthGroup.classList.add('hidden');
            } else {
                dayGroup.classList.add('hidden');
                monthGroup.classList.remove('hidden');
            }
        }

        function toggleCreateModal() {
            const modal = document.getElementById('createModal');
            if(modal) { modal.classList.toggle('hidden'); modal.classList.toggle('flex'); }
        }
        function openStartModal(id, name) {
            document.getElementById('startProjectName').innerText = name;
            document.getElementById('startForm').action = `/hk/special-projects/${id}/start`;
            const modal = document.getElementById('startModal');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function closeStartModal() { document.getElementById('startModal').classList.replace('flex', 'hidden'); }
        
        function openCompleteModal(id, name) {
            document.getElementById('completeProjectName').innerText = name;
            document.getElementById('completeForm').action = `/hk/special-projects/${id}/complete`;
            const modal = document.getElementById('completeModal');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function closeCompleteModal() { document.getElementById('completeModal').classList.replace('flex', 'hidden'); }
    </script>
</x-app-layout>