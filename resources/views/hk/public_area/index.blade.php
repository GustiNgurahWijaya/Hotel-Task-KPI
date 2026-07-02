<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 selection:bg-transparent">
            <div>
                <h2 class="font-serif font-semibold text-2xl text-slate-800 leading-tight">
                    Public Area Daily Worksheet
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Manifest checklist kebersihan fasilitas umum vila, pengisian area supplies, dan tracking penugasan harian.</p>
            </div>
            <button onclick="togglePaModal()" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm shadow-md shadow-amber-500/10 transition active:scale-[0.98]">
                + Catat Log Area Publik
            </button>
        </div>
    </x-slot>

    <div class="py-6 w-full space-y-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl shadow-sm text-sm flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/60 w-full">
            <div class="p-2 text-gray-900 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[1000px]">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4 w-2/12">Nama Fasilitas / Area</th>
                            <th class="px-4 py-4 text-center w-2/12">Jenis Pembersihan</th>
                            <th class="px-4 py-4 text-center w-1/12">Status</th>
                            <th class="px-6 py-4 w-4/12">Supplies & Refill Material Used</th>
                            <th class="px-6 py-4 w-2/12">Attendant On Duty</th>
                            <th class="px-4 py-4 text-center w-1/12">Time Log</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($logs as $log)
                            <tr class="hover:bg-slate-50/50 transition duration-150">
                                <td class="px-6 py-4 font-serif font-bold text-slate-800 text-base">{{ $log->area_name }}</td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 border border-slate-200/60 text-slate-700 rounded-md font-bold text-[10px] uppercase tracking-wider">
                                        {{ str_replace('_', ' ', $log->task_type) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ $log->status == 'cleaned' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                                        {{ $log->status == 'inspected' ? 'bg-amber-50 text-amber-700 border border-amber-100 shadow-sm' : '' }}
                                        {{ $log->status == 'pending' ? 'bg-rose-50 text-rose-700 border border-rose-100' : '' }}
                                    ">
                                        {{ $log->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 space-y-1">
                                    <div class="flex flex-wrap gap-1 selection:bg-transparent">
                                        @forelse($log->itemUsages as $usage)
                                            <span class="inline-flex items-center text-[11px] bg-slate-100/70 text-slate-700 font-medium px-2 py-0.5 rounded border border-slate-200/40">
                                                <strong class="text-slate-900 mr-1">{{ $usage->inventory->item_name }}</strong> (x{{ $usage->qty_used }} {{ $usage->inventory->unit }})
                                            </span>
                                        @empty
                                            <span class="text-slate-400 text-xs italic">Standar area maintenance tanpa pemakaian supplies gudang.</span>
                                        @endforelse
                                    </div>
                                    @if($log->notes)
                                        <p class="text-xs text-slate-400 font-medium mt-1">Rmks: <span class="italic">"{{ $log->notes }}"</span></p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-700">{{ $log->attendant->name }}</td>
                                <td class="px-4 py-4 text-center text-xs text-slate-400 font-medium whitespace-nowrap">{{ $log->created_at->format('H:i | d M') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30">Belum ada log checklist kebersihan area publik yang diinput hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="paModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 overflow-hidden border border-slate-100 transform scale-95 transition-all max-h-[88vh] flex flex-col">
            
            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="text-lg font-serif font-semibold text-amber-400">Public Area Maintenance Sheet</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Log harian pembersihan fasilitas umum properti.</p>
                </div>
                <button onclick="togglePaModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form action="{{ route('hk.public_area.store') }}" method="POST" class="overflow-y-auto p-6 space-y-5 flex-1 no-scrollbar bg-slate-50/50">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-white p-4 rounded-xl border border-slate-200/60 shadow-sm">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lokasi Area</label>
                        {{-- MENGGANTI INPUT TEKS MENJADI DROPDOWN STRUKTUR EXCEL BAPAK --}}
                        <select name="area_name" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white cursor-pointer focus:ring-amber-500 font-serif font-bold text-slate-800" required>
                            <option value="" disabled selected>-- Pilih Lokasi --</option>
                            <optgroup label="1. Restaurant Sektor">
                                <option value="Restaurant Area">Restaurant Area</option>
                                <option value="Fish Pond (Kolam Ikan)">Fish Pond (Kolam Ikan)</option>
                                <option value="Toilet Cewek Restaurant">Toilet Cewek Restaurant</option>
                                <option value="Toilet Cowok Restaurant">Toilet Cowok Restaurant</option>
                            </optgroup>
                            <optgroup label="2. Main Pool Sektor">
                                <option value="Main Pool Area">Main Pool Area</option>
                                <option value="Gazebo 1">Gazebo 1</option>
                                <option value="Gazebo 2">Gazebo 2</option>
                                <option value="Gazebo 3">Gazebo 3</option>
                                <option value="Sun Bed (Kursi Jemur)">Sun Bed (Kursi Jemur)</option>
                            </optgroup>
                            <optgroup label="3. Lobby Sektor">
                                <option value="Lobby Area">Lobby Area</option>
                                <option value="Sofa Lobby">Sofa Lobby</option>
                                <option value="Rak Kaca">Rak Kaca</option>
                                <option value="Lampu Gantung">Lampu Gantung</option>
                                <option value="Toilet Cewek Lobby">Toilet Cewek Lobby</option>
                                <option value="Toilet Cowok Lobby">Toilet Cowok Lobby</option>
                            </optgroup>
                            <optgroup label="4. Canteen Sektor">
                                <option value="Canteen Area">Canteen Area</option>
                                <option value="Toilet Atas Canteen">Toilet Atas Canteen</option>
                                <option value="Toilet Bawah Canteen">Toilet Bawah Canteen</option>
                            </optgroup>
                            <optgroup label="5. Padma Sektor">
                                <option value="Padma Area">Padma Area</option>
                                <option value="Saka 4">Saka 4</option>
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Metode Job</label>
                        <select name="task_type" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white cursor-pointer focus:ring-amber-500 font-semibold text-slate-700">
                            <option value="dusting">Dusting (Lap Debu)</option>
                            <option value="mopping">Mopping (Pel Lantai)</option>
                            <option value="glass_cleaning">Glass Cleaning</option>
                            <option value="deep_cleaning">Deep Cleaning Sektor</option>
                            <option value="general">General Cleaning</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Akhir</label>
                        <select name="status" class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 bg-white cursor-pointer focus:ring-amber-500 font-semibold text-slate-700">
                            <option value="cleaned">Cleaned</option>
                            <option value="inspected">Inspected</option>
                            <option value="pending">Pending Maintenance</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-3 bg-white p-4 rounded-xl border border-slate-200/60 shadow-sm">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-l-4 border-amber-500 pl-2">
                        Material Refill & Pasokan Umum (Discharge Stok)
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[180px] overflow-y-auto no-scrollbar pt-2">
                        @foreach($supplies as $item)
                            <div class="flex items-center justify-between text-xs bg-slate-50 p-2 rounded-lg border border-slate-200/40">
                                <span class="font-medium text-slate-700 truncate max-w-[160px]">{{ $item->item_name }} <span class="text-[10px] text-slate-400 block">Stok: {{ $item->stock_good }}</span></span>
                                {{-- Array items[] ini akan mengirim ID supply beserta qty_used-nya ke controller --}}
                                <input type="number" name="items[{{ $item->id }}]" value="0" min="0" max="{{ $item->stock_good }}" class="w-14 text-center text-xs p-1 border-slate-200 rounded-md font-bold text-slate-800 focus:ring-amber-500">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Catatan Khusus / Temuan Kerusakan di Area (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: Kaca lobby sebelah timur retak rambut, dispenser gym habis..." class="w-full border-slate-200 rounded-xl text-sm py-2 px-3 focus:ring-amber-500"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100 shrink-0">
                    <button type="button" onclick="togglePaModal()" class="px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs shadow-md transition active:scale-[0.98]">Simpan Log Area</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePaModal() {
            const modal = document.getElementById('paModal');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }
    </script>
</x-app-layout>