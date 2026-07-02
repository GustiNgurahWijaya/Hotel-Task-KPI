<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 selection:bg-transparent">
            <div>
                <h2 class="font-serif font-semibold text-2xl text-slate-800 leading-tight">
                    Room Attendance Daily Worksheet
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Digitalisasi log matriks sirkulasi (Linen, Towel & Amenities) berdasarkan pemetaan seksi roster.</p>
            </div>

            @if($todayRoster && strtolower($todayRoster->shift) == 'off')
            <span class="bg-rose-50 border border-rose-200 text-rose-600 font-bold px-4 py-2.5 rounded-xl text-xs shadow-sm">
                🔒 Roster Hari Ini: DAY OFF (Libur)
            </span>
            @else
            <button onclick="toggleWorksheetModal()" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm shadow-md shadow-amber-500/10 transition active:scale-[0.98]">
                + Input Daily Sheet
            </button>
            @endif
        </div>
    </x-slot>

    <div class="py-6 w-full space-y-6" x-data="{ currentTab: '{{ $todayRoster && in_array(strtolower($todayRoster->shift), ['evening', 'afternoon']) ? 'afternoon' : 'morning' }}' }">
        
        {{-- LIVE DUTY BANNER --}}
        <div class="bg-slate-900 rounded-xl p-4 text-white border border-slate-800 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full">
            <div>
                <span class="text-[9px] bg-amber-400 text-slate-950 px-2 py-0.5 rounded font-bold uppercase tracking-wider">Live Duty Check</span>
                <h4 class="text-sm font-semibold mt-1">Jadwal Anda Hari Ini ({{ now()->format('d M Y') }}):</h4>
                <p class="text-xs text-slate-400 mt-0.5">
                    @if($todayRoster)
                    Shift: <span class="text-white font-bold uppercase">{{ $todayRoster->shift }}</span> |
                    Tugas: <span class="text-amber-400 font-bold">
                        @if(strtoupper($todayRoster->assignment_type) == 'FL')
                            Floater (RA + PA Sore)
                        @else
                            {{ $todayRoster->assignment_type == 'RA' ? 'Room Attendant' : 'Public Area' }}
                        @endif
                    </span>
                    {{ $todayRoster->section ? '(Section '.$todayRoster->section.')' : '' }}
                    @else
                    <span class="text-rose-400 italic">Jadwal roster Anda untuk hari ini belum diinput oleh Manager. Opsi input form akan dibuka manual.</span>
                    @endif
                </p>
            </div>
        </div>

        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl shadow-sm text-sm flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            {{ session('success') }}
        </div>
        @endif

        {{-- NAVIGATION TAB LAYOUT (Sangat memudahkan Tim HK) --}}
        <div class="flex border-b border-slate-200 gap-2 selection:bg-transparent">
            <button @click="currentTab = 'morning'" 
                    :class="currentTab === 'morning' ? 'border-amber-500 text-amber-600 font-bold bg-amber-500/5' : 'border-transparent text-slate-400 hover:text-slate-600 font-medium'"
                    class="px-5 py-3 border-b-2 text-sm transition-all rounded-t-xl flex items-center gap-2">
                🌅 Morning Session Log
                <span class="bg-slate-100 text-slate-600 px-2 py-0.5 text-2xs rounded-full font-bold">
                    {{ $worksheets->filter(fn($w) => !in_array(strtolower($w->assignment_type), ['fl']) && !str_contains(strtolower($w->notes), 'turn down') && !str_contains(strtolower($w->notes), 'sore'))->count() }}
                </span>
            </button>
            <button @click="currentTab = 'afternoon'" 
                    :class="currentTab === 'afternoon' ? 'border-indigo-500 text-indigo-600 font-bold bg-indigo-500/5' : 'border-transparent text-slate-400 hover:text-slate-600 font-medium'"
                    class="px-5 py-3 border-b-2 text-sm transition-all rounded-t-xl flex items-center gap-2">
                🌌 Afternoon / Floater Log
                <span class="bg-slate-100 text-slate-600 px-2 py-0.5 text-2xs rounded-full font-bold">
                    {{ $worksheets->filter(fn($w) => strtolower($w->assignment_type) === 'fl' || str_contains(strtolower($w->notes), 'turn down') || str_contains(strtolower($w->notes), 'sore'))->count() }}
                </span>
            </button>
        </div>

        {{-- MAIN DATA TABLE --}}
        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/60 w-full">
            <div class="p-2 text-gray-900 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[1100px]">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4 w-1/12">Room No</th>
                            <th class="px-4 py-4 text-center w-2/12">Status</th>
                            <th class="px-4 py-4 text-center w-1/12">Tipe / Section</th>
                            <th class="px-6 py-4 w-4/12">Sirkulasi Logistik Kamar (In / Out)</th>
                            <th class="px-6 py-4 w-2/12">Attendant</th>
                            <th class="px-6 py-4 text-center w-1/12">Logged Time</th>
                            <th class="px-6 py-4 text-center w-1/12">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($worksheets as $log)
                            @php
                                // Klasifikasi baris data berdasarkan indikator tugas sore
                                $isAfternoonLog = (strtolower($log->assignment_type) === 'fl' || str_contains(strtolower($log->notes), 'turn down') || str_contains(strtolower($log->notes), 'sore'));
                            @endphp

                            {{-- Filter Baris HTML Menggunakan AlpineJS Directive berdasarkan Tab Aktif --}}
                            <tr class="hover:bg-slate-50/50 transition duration-150" 
                                x-show="currentTab === 'afternoon' ? {{ $isAfternoonLog ? 'true' : 'false' }} : {{ !$isAfternoonLog ? 'true' : 'false' }}">
                                <td class="px-6 py-4 font-serif font-bold text-slate-800 text-base">{{ $log->room_number }}</td>
                                <td class="px-4 py-4 text-center">
                                    <form action="{{ route('hk.room_worksheet.updateStatus', $log->id) }}" method="POST" onchange="this.submit()">
                                        @csrf
                                        @method('PATCH')
                                        <select name="room_status" class="text-[11px] font-bold uppercase tracking-wider rounded-md border-none py-1 px-2.5 cursor-pointer focus:ring-1 focus:ring-amber-500
                                            {{ $log->room_status == 'occupied' ? 'bg-indigo-50 text-indigo-700' : '' }}
                                            {{ $log->room_status == 'vacant_clean' ? 'bg-emerald-50 text-emerald-700' : '' }}
                                            {{ $log->room_status == 'vacant_dirty' ? 'bg-rose-50 text-rose-700' : '' }}
                                            {{ $log->room_status == 'inspected' ? 'bg-amber-50 text-amber-700' : '' }}
                                            {{ $log->room_status == 'occupied_dirty' ? 'bg-orange-50 text-orange-700' : '' }}
                                            {{ $log->room_status == 'expected_arrival' ? 'bg-sky-50 text-sky-700' : '' }}
                                            {{ $log->room_status == 'expected_departure' ? 'bg-cyan-50 text-cyan-700' : '' }}
                                            {{ $log->room_status == 'service_refused' ? 'bg-slate-100 text-slate-600' : '' }}
                                            {{ $log->room_status == 'dnd' ? 'bg-purple-50 text-purple-700' : '' }}
                                            {{ $log->room_status == 'ooo' ? 'bg-red-50 text-red-700' : '' }}
                                            {{ $log->room_status == 'sleep_out' ? 'bg-fuchsia-50 text-fuchsia-700' : '' }}
                                        ">
                                            <option value="vacant_dirty" {{ $log->room_status == 'vacant_dirty' ? 'selected' : '' }}>Vacant Dirty</option>
                                            <option value="vacant_clean" {{ $log->room_status == 'vacant_clean' ? 'selected' : '' }}>Vacant Clean</option>
                                            <option value="occupied" {{ $log->room_status == 'occupied' ? 'selected' : '' }}>Occupied Clean</option>
                                            <option value="inspected" {{ $log->room_status == 'inspected' ? 'selected' : '' }}>Inspected</option>
                                            <option value="occupied_dirty" {{ $log->room_status == 'occupied_dirty' ? 'selected' : '' }}>Occupied Dirty</option>
                                            <option value="expected_arrival" {{ $log->room_status == 'expected_arrival' ? 'selected' : '' }}>Expected Arrival</option>
                                            <option value="expected_departure" {{ $log->room_status == 'expected_departure' ? 'selected' : '' }}>Expected Departure</option>
                                            <option value="service_refused" {{ $log->room_status == 'service_refused' ? 'selected' : '' }}>Service Refused</option>
                                            <option value="dnd" {{ $log->room_status == 'dnd' ? 'selected' : '' }}>Do Not Disturb</option>
                                            <option value="ooo" {{ $log->room_status == 'ooo' ? 'selected' : '' }}>Out of Order</option>
                                            <option value="sleep_out" {{ $log->room_status == 'sleep_out' ? 'selected' : '' }}>Sleep Out</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold border 
                                        {{ $log->assignment_type == 'FL' ? 'bg-indigo-500/10 text-indigo-600 border-indigo-500/20' : ($log->assignment_type == 'PA' ? 'bg-slate-100 text-slate-700 border-slate-200' : 'bg-amber-500/10 text-amber-500 border-amber-500/20') }}">
                                        {{ $log->assignment_type == 'FL' ? 'Floater' : $log->assignment_type }} {{ $log->section ? '(Sec '.$log->section.')' : '' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 space-y-1">
                                    <div class="flex flex-wrap gap-1.5 selection:bg-transparent">
                                        @forelse($log->itemUsages as $usage)
                                        <span class="inline-flex items-center text-[11px] bg-slate-50 text-slate-700 font-medium px-2 py-1 rounded border border-slate-200/60 shadow-sm">
                                            <strong class="text-slate-900 mr-1.5">{{ $usage->inventory->item_name }}</strong>
                                            <span class="text-emerald-600 font-bold">In: {{ $usage->qty_in }}</span>
                                            <span class="text-slate-300 mx-1">|</span>
                                            <span class="text-rose-500 font-bold">Out: {{ $usage->qty_out }}</span>
                                        </span>
                                        @empty
                                        <span class="text-slate-400 text-xs italic">Hanya update status fisik kamar.</span>
                                        @endforelse
                                    </div>
                                    @if($log->notes)
                                    <p class="text-xs text-slate-400 font-medium mt-1">Remarks: <span class="italic">"{{ $log->notes }}"</span></p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-700">{{ $log->attendant->name }}</td>
                                <td class="px-6 py-4 text-center text-xs text-slate-400 font-medium whitespace-nowrap">{{ $log->created_at->format('d M | H:i') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <button type="button"
                                        onclick="openEditModal({{ $log->id }}, '{{ $log->room_number }}', '{{ $log->room_status }}', '{{ $log->notes }}', '{{ json_encode($log->itemUsages) }}')"
                                        class="text-amber-500 hover:text-amber-600 font-bold text-xs bg-amber-50 hover:bg-amber-100 px-2.5 py-1.5 rounded-lg transition">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30">Belum ada lembar aktivitas kamar yang tercatat hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= MODAL INPUT DISPATCH ================= -->
    <div id="worksheetModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl max-w-5xl w-full mx-4 overflow-hidden border border-slate-100 transform scale-95 transition-all max-h-[92vh] flex flex-col">
            
            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="text-lg font-serif font-semibold text-amber-400">Room Attendant Daily Worksheet</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Log sirkulasi material berdasarkan wilayah kerja roster harian.</p>
                </div>
                <button onclick="toggleWorksheetModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('hk.room_worksheet.store') }}" method="POST" class="overflow-y-auto p-6 space-y-6 flex-1 no-scrollbar bg-slate-50/50">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-white p-4 rounded-xl border border-slate-200/60 shadow-sm">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Penugasan Roster</label>
                        @if($todayRoster && (strtolower($todayRoster->shift) === 'evening' || strtolower($todayRoster->shift) === 'afternoon' || strtoupper($todayRoster->assignment_type) === 'FL'))
                            <select name="assignment_type" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white font-bold focus:ring-amber-500">
                                <option value="FL">Floater (RA + PA Sore)</option>
                                <option value="RA">Room Attendant (RA)</option>
                                <option value="PA">Public Area (PA)</option>
                            </select>
                        @else
                            <select class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-slate-50 text-slate-500 font-bold cursor-not-allowed" disabled>
                                <option value="RA" {{ ($todayRoster && $todayRoster->assignment_type == 'RA') ? 'selected' : '' }}>Room Attendant (RA)</option>
                                <option value="PA" {{ ($todayRoster && $todayRoster->assignment_type == 'PA') ? 'selected' : '' }}>Public Area (PA)</option>
                            </select>
                            <input type="hidden" name="assignment_type" value="{{ $todayRoster ? $todayRoster->assignment_type : 'RA' }}">
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sektor Section</label>
                        @if($todayRoster && (strtolower($todayRoster->shift) === 'evening' || strtolower($todayRoster->shift) === 'afternoon' || strtoupper($todayRoster->assignment_type) === 'FL'))
                            <select name="section" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white font-semibold focus:ring-amber-500">
                                <option value="">Tanpa Sektor (Akses Penuh)</option>
                                <option value="1">Section 1</option>
                                <option value="2">Section 2</option>
                            </select>
                        @else
                            <select class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-slate-50 text-slate-500 font-semibold cursor-not-allowed" disabled>
                                <option value="1" {{ ($todayRoster && $todayRoster->section == '1') ? 'selected' : '' }}>Section 1</option>
                                <option value="2" {{ ($todayRoster && $todayRoster->section == '2') ? 'selected' : '' }}>Section 2</option>
                            </select>
                            <input type="hidden" name="section" value="{{ $todayRoster ? $todayRoster->section : '1' }}">
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Fisik Kamar</label>
                        <select name="room_status" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white focus:ring-amber-500 font-bold text-slate-700" required>
                            <option value="vacant_dirty">Vacant Dirty (VD)</option>
                            <option value="vacant_clean">Vacant Clean (VC)</option>
                            <option value="occupied">Occupied Clean (OC)</option>
                            <option value="inspected">Inspected (IS)</option>
                            <option value="occupied_dirty">Occupied Dirty (OD)</option>
                            <option value="expected_arrival">Expected Arrival (EA)</option>
                            <option value="expected_departure">Expected Departure (ED)</option>
                            <option value="service_refused">Service Refused (SR)</option>
                            <option value="dnd">Do Not Disturb (DND)</option>
                            <option value="ooo">Out of Order (OOO)</option>
                            <option value="sleep_out">Sleep Out (SO)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor Kamar / Area Vila</label>
                        <select name="room_number" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white focus:ring-amber-500 font-serif font-bold text-slate-800" required>
                            @if($todayRoster && (strtolower($todayRoster->shift) === 'evening' || strtolower($todayRoster->shift) === 'afternoon' || strtoupper($todayRoster->assignment_type) === 'FL'))
                                <optgroup label="Villa Sektor - Section 1">
                                    @foreach(['101','102','103','104','105','106','107','108','109','110','120 A','120 B'] as $r)
                                        <option value="Villa {{ $r }}">Villa {{ $r }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Villa Sektor - Section 2">
                                    @foreach(['111','112','113','114','115','116','117 A','117 B','118 A','118 B','119 A','119 B'] as $r)
                                        <option value="Villa {{ $r }}">Villa {{ $r }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Public Area Facilities">
                                    <option value="Lobby Utama">Lobby Utama</option>
                                    <option value="Main Pool Area">Main Pool Area</option>
                                    <option value="Gym Center">Gym Center</option>
                                    <option value="Public Toilet Lobby">Public Toilet Lobby</option>
                                    <option value="Restaurant Sektor">Restaurant Sektor</option>
                                </optgroup>
                            @elseif($todayRoster)
                                @if($todayRoster->assignment_type === 'RA' && $todayRoster->section == '1')
                                    <optgroup label="Villa Sektor - Section 1 (Sesuai Roster)">
                                        @foreach(['101','102','103','104','105','106','107','108','109','110','120 A','120 B'] as $r)
                                            <option value="Villa {{ $r }}">Villa {{ $r }}</option>
                                        @endforeach
                                    </optgroup>
                                @elseif($todayRoster->assignment_type === 'RA' && $todayRoster->section == '2')
                                    <optgroup label="Villa Sektor - Section 2 (Sesuai Roster)">
                                        @foreach(['111','112','113','114','115','116','117 A','117 B','118 A','118 B','119 A','119 B'] as $r)
                                            <option value="Villa {{ $r }}">Villa {{ $r }}</option>
                                        @endforeach
                                    </optgroup>
                                @elseif($todayRoster->assignment_type === 'PA')
                                    <optgroup label="Public Area Facilities (Sesuai Roster)">
                                        <option value="Lobby Utama">Lobby Utama</option>
                                        <option value="Main Pool Area">Main Pool Area</option>
                                        <option value="Gym Center">Gym Center</option>
                                        <option value="Public Toilet Lobby">Public Toilet Lobby</option>
                                        <option value="Restaurant Sektor">Restaurant Sektor</option>
                                    </optgroup>
                                @endif
                            @else
                                <optgroup label="Semua Wilayah Properti (Fallback)">
                                    @foreach(['101','102','103','104','105','106','107','108','109','110','120 A','120 B','111','112','113','114','115','116','117 A','117 B','118 A','118 B','119 A','119 B'] as $r)
                                        <option value="Villa {{ $r }}">Villa {{ $r }}</option>
                                    @endforeach
                                    <option value="Lobby Utama">Lobby Utama</option>
                                    <option value="Main Pool Area">Main Pool Area</option>
                                    <option value="Gym Center">Gym Center</option>
                                </optgroup>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-900 border-l-4 border-amber-500 pl-2">
                        Matriks Distribusi Material (Linen, Towel, & Guest Amenities)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- LOG LINEN -->
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col">
                            <div class="bg-slate-800 text-amber-400 px-4 py-2 text-xs font-bold tracking-wide uppercase">🛏️ LINEN LOGS</div>
                            <div class="p-3 divide-y divide-slate-100 max-h-[280px] overflow-y-auto no-scrollbar flex-1 space-y-2">
                                @foreach($linens as $linen)
                                <div class="py-1 space-y-1.5">
                                    <div class="flex justify-between items-center text-xs">
                                        <span class="font-bold text-slate-700 truncate max-w-[150px]">{{ $linen->item_name }}</span>
                                        <span class="text-[10px] text-slate-400">Gd: {{ $linen->stock_good }}</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <div class="flex-1 flex items-center bg-emerald-50 rounded-lg px-2 border border-emerald-100">
                                            <span class="text-[10px] font-bold text-emerald-700 mr-1">IN:</span>
                                            <input type="number" name="items[{{ $linen->id }}][in]" value="0" min="0" max="{{ $linen->stock_good }}" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-emerald-800 focus:ring-0">
                                        </div>
                                        <div class="flex-1 flex items-center bg-rose-50 rounded-lg px-2 border border-rose-100">
                                            <span class="text-[10px] font-bold text-rose-700 mr-1">OUT:</span>
                                            <input type="number" name="items[{{ $linen->id }}][out]" value="0" min="0" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-rose-800 focus:ring-0">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- LOG TOWEL -->
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col">
                            <div class="bg-slate-800 text-amber-400 px-4 py-2 text-xs font-bold tracking-wide uppercase">🧽 TOWEL LOGS</div>
                            <div class="p-3 divide-y divide-slate-100 max-h-[280px] overflow-y-auto no-scrollbar flex-1 space-y-2">
                                @foreach($towels as $towel)
                                <div class="py-1 space-y-1.5">
                                    <div class="flex justify-between items-center text-xs">
                                        <span class="font-bold text-slate-700 truncate max-w-[150px]">{{ $towel->item_name }}</span>
                                        <span class="text-[10px] text-slate-400">Gd: {{ $towel->stock_good }}</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <div class="flex-1 flex items-center bg-emerald-50 rounded-lg px-2 border border-emerald-100">
                                            <span class="text-[10px] font-bold text-emerald-700 mr-1">IN:</span>
                                            <input type="number" name="items[{{ $towel->id }}][in]" value="0" min="0" max="{{ $towel->stock_good }}" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-emerald-800 focus:ring-0">
                                        </div>
                                        <div class="flex-1 flex items-center bg-rose-50 rounded-lg px-2 border border-rose-100">
                                            <span class="text-[10px] font-bold text-rose-700 mr-1">OUT:</span>
                                            <input type="number" name="items[{{ $towel->id }}][out]" value="0" min="0" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-rose-800 focus:ring-0">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- LOG AMENITIES -->
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col">
                            <div class="bg-slate-800 text-amber-400 px-4 py-2 text-xs font-bold tracking-wide uppercase">🧼 GUEST AMENITIES</div>
                            <div class="p-3 divide-y divide-slate-100 max-h-[280px] overflow-y-auto no-scrollbar flex-1 space-y-2">
                                @foreach($amenities as $amn)
                                <div class="py-1 space-y-1.5">
                                    <div class="flex justify-between items-center text-xs">
                                        <span class="font-bold text-slate-700 truncate max-w-[150px]">{{ $amn->item_name }}</span>
                                        <span class="text-[10px] text-slate-400">Gd: {{ $amn->stock_good }}</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <div class="flex-1 flex items-center bg-emerald-50 rounded-lg px-2 border border-emerald-100">
                                            <span class="text-[10px] font-bold text-emerald-700 mr-1">IN:</span>
                                            <input type="number" name="items[{{ $amn->id }}][in]" value="0" min="0" max="{{ $amn->stock_good }}" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-emerald-800 focus:ring-0">
                                        </div>
                                        <div class="flex-1 flex items-center bg-rose-50 rounded-lg px-2 border border-rose-100">
                                            <span class="text-[10px] font-bold text-rose-700 mr-1">OUT:</span>
                                            <input type="number" name="items[{{ $amn->id }}][out]" value="0" min="0" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-rose-800 focus:ring-0">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Special Cleaning / Remarks (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Catatan temuan kendala fisik properti atau permintaan khusus tamu sore/malam hari..." class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 focus:ring-amber-500"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100 shrink-0">
                    <button type="button" onclick="toggleWorksheetModal()" class="px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs shadow-md transition">Simpan Log Matriks</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL EDIT DATA WORKSHEET ================= -->
    <div id="editWorksheetModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl max-w-5xl w-full mx-4 overflow-hidden border border-slate-100 transform scale-95 transition-all max-h-[92vh] flex flex-col">

            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="text-md font-serif font-semibold text-amber-400">Koreksi & Edit Daily Worksheet</h3>
                    <p class="text-[11px] text-slate-400">Modifikasi menyeluruh status kamar, distribusi logistik material, dan lembar remarks.</p>
                </div>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="editWorksheetForm" method="POST" class="overflow-y-auto p-6 space-y-6 flex-1 no-scrollbar bg-slate-50/50">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-4 rounded-xl border border-slate-200/60 shadow-sm">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor Kamar / Area Vila</label>
                        <select name="room_number" id="editRoomNumber" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white focus:ring-amber-500 font-serif font-bold text-slate-800" required>
                            <optgroup label="Semua Wilayah Kamar & Sektor Properti">
                                @foreach(['Villa 101','Villa 102','Villa 103','Villa 104','Villa 105','Villa 106','Villa 107','Villa 108','Villa 109','Villa 110','Villa 120 A','Villa 120 B','Villa 111','Villa 112','Villa 113','Villa 114','Villa 115','Villa 116','Villa 117 A','Villa 117 B','Villa 118 A','Villa 118 B','Villa 119 A','Villa 119 B'] as $r)
                                    <option value="{{ $r }}">{{ $r }}</option>
                                @endforeach
                                @foreach(['Lobby Utama','Main Pool Area','Gym Center','Public Toilet Lobby','Restaurant Sektor'] as $p)
                                    <option value="{{ $p }}">{{ $p }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Fisik Kamar</label>
                        <select name="room_status" id="editRoomStatus" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white focus:ring-amber-500 font-bold text-slate-700" required>
                            <option value="vacant_dirty">Vacant Dirty (VD)</option>
                            <option value="vacant_clean">Vacant Clean (VC)</option>
                            <option value="occupied">Occupied Clean (OC)</option>
                            <option value="inspected">Inspected (IS)</option>
                            <option value="occupied_dirty">Occupied Dirty (OD)</option>
                            <option value="expected_arrival">Expected Arrival (EA)</option>
                            <option value="expected_departure">Expected Departure (ED)</option>
                            <option value="service_refused">Service Refused (SR)</option>
                            <option value="dnd">Do Not Disturb (DND)</option>
                            <option value="ooo">Out of Order (OOO)</option>
                            <option value="sleep_out">Sleep Out (SO)</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-900 border-l-4 border-amber-500 pl-2">
                        Koreksi Kuantitas Sirkulasi Barang (In / Out)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach([['linens', $linens], ['towels', $towels], ['amenities', $amenities]] as $group)
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col">
                            <div class="bg-slate-800 text-amber-400 px-4 py-2 text-xs font-bold tracking-wide uppercase">
                                {{ $group[0] === 'linens' ? '🛏️ LINEN LOGS' : ($group[0] === 'towels' ? '🧽 TOWEL LOGS' : '🧼 GUEST AMENITIES') }}
                            </div>
                            <div class="p-3 divide-y divide-slate-100 max-h-[240px] overflow-y-auto no-scrollbar flex-1 space-y-2">
                                @foreach($group[1] as $item)
                                <div class="py-1 space-y-1.5">
                                    <div class="flex justify-between items-center text-xs">
                                        <span class="font-bold text-slate-700 truncate max-w-[150px]">{{ $item->item_name }}</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <div class="flex-1 flex items-center bg-emerald-50 rounded-lg px-2 border border-emerald-100">
                                            <span class="text-[10px] font-bold text-emerald-700 mr-1">IN:</span>
                                            <input type="number" name="items[{{ $item->id }}][in]" id="edit_item_{{ $item->id }}_in" value="0" min="0" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-emerald-800 focus:ring-0">
                                        </div>
                                        <div class="flex-1 flex items-center bg-rose-50 rounded-lg px-2 border border-rose-100">
                                            <span class="text-[10px] font-bold text-rose-700 mr-1">OUT:</span>
                                            <input type="number" name="items[{{ $item->id }}][out]" id="edit_item_{{ $item->id }}_out" value="0" min="0" class="w-full bg-transparent border-none p-1 text-xs text-center font-bold text-rose-800 focus:ring-0">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Special Cleaning / Remarks (Catatan)</label>
                    <textarea name="notes" id="editNotes" rows="2" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 focus:ring-amber-500" placeholder="Ketik remarks jika ada temuan khusus..."></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100 shrink-0">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs shadow-md transition">Simpan Perubahan Total</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleWorksheetModal() {
            const modal = document.getElementById('worksheetModal');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function openEditModal(id, roomNumber, roomStatus, notes, currentItemsJson) {
            const modal = document.getElementById('editWorksheetModal');

            document.getElementById('editRoomNumber').value = roomNumber;
            document.getElementById('editRoomStatus').value = roomStatus;
            document.getElementById('editNotes').value = notes;

            document.querySelectorAll("[id^='edit_item_']").forEach(input => input.value = 0);

            if (currentItemsJson) {
                const usages = JSON.parse(currentItemsJson);
                usages.forEach(usage => {
                    const inputIn = document.getElementById(`edit_item_${usage.hk_inventory_id}_in`);
                    const inputOut = document.getElementById(`edit_item_${usage.hk_inventory_id}_out`);
                    if (inputIn) inputIn.value = usage.qty_in;
                    if (inputOut) inputOut.value = usage.qty_out;
                });
            }

            document.getElementById('editWorksheetForm').action = `/hk/room-worksheet/${id}`;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editWorksheetModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>
</x-app-layout>