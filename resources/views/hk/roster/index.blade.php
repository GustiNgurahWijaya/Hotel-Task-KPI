<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 selection:bg-transparent">
            <div>
                <h2 class="font-serif font-semibold text-2xl text-slate-800 leading-tight">
                    Housekeeping Duty Roster
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Manajemen jadwal shift, tipe penugasan (RA/PA), dan pembagian seksi harian tim.</p>
            </div>
            
            {{-- SINKRONISASI MIDDLEWARE: HANYA MANAGER ATAU SUPERADMIN YANG BISA MENGATUR --}}
            @if(Auth::check() && (Auth::user()->role === 'manager' || Auth::user()->role === 'superadmin'))
                <button onclick="toggleRosterModal()" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm shadow-md shadow-amber-500/10 transition active:scale-[0.98]">
                    + Atur Jadwal Roster
                </button>
            @endif
        </div>
    </x-slot>

    <div class="py-6 w-full space-y-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl shadow-sm text-sm flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ session('success') }}
            </div>
        @endif

        {{-- ALERT BLOCK JIKA STAFF BIASA MENCOBA MENGAKSES SECARA ILEGAL --}}
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl shadow-sm text-sm flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/60 w-full">
            <div class="p-4 bg-slate-50/50 border-b border-slate-100 flex justify-between items-center flex-wrap gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    Periode: <span class="text-slate-800 font-serif">{{ now()->format('F Y') }}</span>
                </span>
                <div class="flex items-center gap-4 text-xs font-medium text-slate-400 selection:bg-transparent">
                    <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-emerald-500"></span> Morning (M)</div>
                    <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-indigo-500"></span> Evening (E)</div>
                    <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-amber-500"></span> Floater RA+PA (FL)</div>
                    <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-rose-500"></span> Day Off (OFF)</div>
                </div>
            </div>

            <div class="p-2 text-gray-900 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[1000px]">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/30 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4 w-3/12">Nama Staff</th>
                            <th class="px-4 py-4 text-center w-2/12">Tanggal</th>
                            <th class="px-4 py-4 text-center w-2/12">Shift</th>
                            <th class="px-4 py-4 text-center w-3/12">Tugas / Section</th>
                            <th class="px-6 py-4 w-2/12">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($rosters as $roster)
                            <tr class="hover:bg-slate-50/50 transition duration-150">
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $roster->user->name }}
                                </td>
                                <td class="px-4 py-4 text-center font-medium text-slate-600">
                                    {{ \Carbon\Carbon::parse($roster->date)->format('d M Y') }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide
                                        {{ in_array(strtolower($roster->shift), ['morning', 'm']) ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                                        {{ in_array(strtolower($roster->shift), ['evening', 'afternoon', 'e']) ? 'bg-indigo-50 text-indigo-700 border border-indigo-100' : '' }}
                                        {{ strtolower($roster->shift) == 'night' ? 'bg-slate-800 text-white shadow-sm' : '' }}
                                        {{ strtolower($roster->shift) == 'off' ? 'bg-rose-50 text-rose-600 border border-rose-100' : '' }}
                                    ">
                                        {{ $roster->shift }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    @if(strtoupper($roster->assignment_type) == 'OFF')
                                        <span class="text-xs text-rose-400 italic font-medium">Libur Sesuai Roster</span>
                                    @elseif(strtoupper($roster->assignment_type) == 'FL')
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold border bg-amber-500/10 text-amber-600 border-amber-500/20">
                                            Floater (RA + PA Afternoon Duty)
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold border {{ $roster->assignment_type == 'PA' ? 'bg-slate-100 text-slate-700 border-slate-200' : 'bg-amber-500/10 text-amber-600 border-amber-500/20' }}">
                                            {{ $roster->assignment_type == 'RA' ? 'Room Attendant' : 'Public Area (PA)' }}
                                            {{ $roster->section ? ' - Sec '.$roster->section : '' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400 max-w-[200px] truncate" title="{{ $roster->notes }}">
                                    {{ $roster->notes ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30">
                                    Belum ada perencanaan roster penugasan yang dibuat untuk bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL HANYA AKAN DI-RENDER UTUH OLEH ENGINE BLADE JIKA AKUN YANG LOGIN ADALAH MANAGER/SUPERADMIN --}}
    @if(Auth::check() && (Auth::user()->role === 'manager' || Auth::user()->role === 'superadmin'))
    <div id="rosterModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 overflow-hidden border border-slate-100 transform scale-95 transition-all flex flex-col" 
             x-data="{ 
                shiftType: 'morning',
                assignType: 'RA' 
             }">
            
            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="text-lg font-serif font-semibold text-amber-400">Atur Jadwal & Tugas Staff</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Alokasikan shift kerja beserta peranan wilayah operasional (Section).</p>
                </div>
                <button onclick="toggleRosterModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            {{-- Form action diarahkan ke rute store yang sudah seragam di web.php --}}
            <form action="{{ route('hk.roster.store') }}" method="POST" class="p-6 space-y-4 bg-slate-50/50">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Staff Housekeeping</label>
                    <select name="user_id" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white cursor-pointer focus:ring-amber-500 font-semibold text-slate-700" required>
                        <option value="" disabled selected>-- Pilih Anggota Tim --</option>
                        @foreach($hkStaffs as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Tanggal</label>
                        <input type="date" name="date" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 focus:ring-amber-500 font-semibold text-slate-700" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Shift Kerja</label>
                        <select name="shift" x-model="shiftType" x-on:change="if(shiftType === 'evening') { assignType = 'FL' } else if(shiftType === 'off') { assignType = 'OFF' } else { assignType = 'RA' }" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white cursor-pointer focus:ring-amber-500 font-semibold text-slate-700" required>
                            <option value="morning">Morning Shift</option>
                            <option value="evening">Afternoon / Evening Shift</option>
                            <option value="night">Night Shift</option>
                            <option value="off">Day Off (Libur)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Peran Tugas</label>
                        <select name="assignment_type" x-model="assignType" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white cursor-pointer focus:ring-amber-500 font-bold text-slate-700" required>
                            <option value="RA">Room Attendant (RA)</option>
                            <option value="PA">Public Area (PA)</option>
                            <option value="FL">Floater (RA + PA Sore)</option>
                            <option value="OFF">OFF / Day Off</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sektor Section</label>
                        <select name="section" :disabled="assignType !== 'RA'" :class="assignType !== 'RA' ? 'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed' : ''" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white cursor-pointer focus:ring-amber-500 font-semibold text-slate-700">
                            <option value="1">Section 1</option>
                            <option value="2">Section 2</option>
                            <option value="">Tanpa Sektor (Sore/PA/Off)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Catatan Khusus / Deskripsi Tambahan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: Log turn down & cek list DND/Refused kamar sore hari..." class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 focus:ring-amber-500"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100 shrink-0">
                    <button type="button" onclick="toggleRosterModal()" class="px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs shadow-md transition active:scale-[0.98]">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
        function toggleRosterModal() {
            const modal = document.getElementById('rosterModal');
            if(modal) {
                modal.classList.toggle('hidden');
                modal.classList.toggle('flex');
            }
        }
    </script>
</x-app-layout>