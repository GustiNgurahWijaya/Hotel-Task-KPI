<x-app-layout>
    <x-slot name="header">
        <!-- HEADER FULL WIDTH SUPER CLEAN -->
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 selection:bg-transparent">
            <div>
                <h2 class="font-serif font-semibold text-2xl text-slate-800 leading-tight">
                    Linen & Amenities Inventory
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Sistem kendali sirkulasi material, stock opname, dan pelacakan kelayakan aset Housekeeping.</p>
            </div>
            
            <button onclick="toggleInventoryModal()" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm shadow-md shadow-amber-500/10 transition active:scale-[0.98]">
                + Registrasi Item Baru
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

        <!-- ================= STATISTIK RINGKASAN STOK (LUXURY CARDS) ================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 w-full">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/60 relative overflow-hidden group hover:-translate-y-0.5 transition-all duration-300">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Jenis Barang</p>
                <h3 class="text-3xl font-serif font-bold text-slate-800 mt-2">{{ $inventories->count() }} <span class="text-xs font-sans font-normal text-slate-400">Items</span></h3>
                <p class="text-[11px] text-slate-400 font-medium mt-4">Terdata di seluruh kategori HK</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/60 relative overflow-hidden group hover:-translate-y-0.5 transition-all duration-300">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kondisi Layak (Good)</p>
                <h3 class="text-3xl font-serif font-bold text-emerald-600 mt-2">{{ $inventories->sum('stock_good') }} <span class="text-xs font-sans font-normal text-slate-400">Pcs</span></h3>
                <p class="text-[11px] text-emerald-600 font-semibold mt-4 flex items-center gap-1">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span> Siap distribusikan ke Villa
                </p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/60 relative overflow-hidden group hover:-translate-y-0.5 transition-all duration-300">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kondisi Rusak (Damaged)</p>
                <h3 class="text-3xl font-serif font-bold text-rose-600 mt-2">{{ $inventories->sum('stock_damaged') }} <span class="text-xs font-sans font-normal text-slate-400">Pcs</span></h3>
                <p class="text-[11px] text-rose-500 font-medium mt-4">Butuh penggantian / reject order</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/60 relative overflow-hidden group hover:-translate-y-0.5 transition-all duration-300">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Akumulasi Total Stok</p>
                <h3 class="text-3xl font-serif font-bold text-slate-800 mt-2">{{ $inventories->sum('stock_good') + $inventories->sum('stock_damaged') }} <span class="text-xs font-sans font-normal text-slate-400">Items</span></h3>
                <p class="text-[11px] text-slate-400 font-medium mt-4">Aset tercatat sirkulasi internal</p>
            </div>
        </div>

        <!-- ================= SUB-MENU CATEGORY FILTER TAB (INTERAKTIF) ================= -->
        <div class="w-full bg-white p-2 rounded-xl shadow-sm border border-slate-200/60 overflow-x-auto flex gap-1 selection:bg-transparent">
            <button onclick="filterCategory('ALL')" id="tab-ALL" class="tab-btn px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-all bg-slate-900 text-white shadow-sm">
                ALL CATEGORIES
            </button>
            <button onclick="filterCategory('towel')" id="tab-towel" class="tab-btn px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-all text-slate-500 hover:text-slate-800 hover:bg-slate-50">
                TOWEL
            </button>
            <button onclick="filterCategory('linen')" id="tab-linen" class="tab-btn px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-all text-slate-500 hover:text-slate-800 hover:bg-slate-50">
                LINEN
            </button>
            <button onclick="filterCategory('guest_amenities')" id="tab-guest_amenities" class="tab-btn px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-all text-slate-500 hover:text-slate-800 hover:bg-slate-50">
                GUEST AMENITIES
            </button>
            <button onclick="filterCategory('office_amenities')" id="tab-office_amenities" class="tab-btn px-4 py-2 rounded-lg text-xs font-bold tracking-wide transition-all text-slate-500 hover:text-slate-800 hover:bg-slate-50">
                OFFICE AMENITIES
            </button>
        </div>

        <!-- ================= TABEL DATA INVENTARIS FULL WIDTH ================= -->
        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/60 w-full">
            <div class="p-2 text-gray-900 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4 w-4/12">Deskripsi Nama Barang</th>
                            <th class="px-6 py-4 text-center w-2/12">Kategori</th>
                            <th class="px-6 py-4 text-center w-1.12">Stok Bagus</th>
                            <th class="px-6 py-4 text-center w-1/12">Stok Rusak</th>
                            <th class="px-6 py-4 text-center w-1/12">Total Akumulasi</th>
                            <th class="px-6 py-4 w-3/12 text-center">Aksi Cepat / Amandemen Stok</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-table-body" class="divide-y divide-slate-100 text-sm">
                        @forelse($inventories as $item)
                            <tr class="inventory-row hover:bg-slate-50/50 transition duration-150" data-cat="{{ $item->category }}">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800 text-base tracking-tight">{{ $item->item_name }}</div>
                                    <div class="text-slate-400 text-xs mt-1 leading-relaxed">{{ $item->remarks ?? 'Tidak ada catatan tambahan lokasi penyimpanan.' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 border border-slate-200/60 text-slate-700 rounded-md font-bold text-[10px] uppercase tracking-wider">
                                        {{ str_replace('_', ' ', $item->category) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-emerald-600 text-base">
                                    {{ $item->stock_good }} <span class="text-xs font-normal text-slate-400">{{ $item->unit }}</span>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-rose-600 text-base">
                                    {{ $item->stock_damaged }} <span class="text-xs font-normal text-slate-400">{{ $item->unit }}</span>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-slate-800 text-base bg-slate-50/40">
                                    {{ $item->stock_good + $item->stock_damaged }} <span class="text-xs font-normal text-slate-400">{{ $item->unit }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <!-- Form Cepat untuk Penyesuaian / Stock Opname Harian -->
                                    <form action="{{ route('hk.inventory.updateStock', $item->id) }}" method="POST" class="flex items-center justify-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="stock_good" value="{{ $item->stock_good }}" title="Stok Bagus" class="w-16 text-xs text-center border-slate-200 rounded-lg p-1 font-semibold focus:ring-amber-500" placeholder="Good" min="0" required>
                                        <input type="number" name="stock_damaged" value="{{ $item->stock_damaged }}" title="Stok Rusak" class="w-16 text-xs text-center border-slate-200 rounded-lg p-1 font-semibold focus:ring-amber-500" placeholder="Dmg" min="0" required>
                                        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-[10px] tracking-wide uppercase px-3 py-1.5 rounded-lg transition">
                                            Update
            </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr id="no-inventory-row">
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30 rounded-b-2xl">
                                    Gudang HK kosong. Belum ada item inventaris yang didaftarkan ke sistem databank.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= MODAL POP-UP: REGISTRASI ITEM BARU (SLICK DESIGN) ================= -->
    <div id="inventoryModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden border border-slate-100 transform scale-95 transition-all">
            <div class="bg-slate-50 px-6 py-4.5 border-b border-slate-100 flex justify-between items-center selection:bg-transparent">
                <div>
                    <h3 class="text-lg font-serif font-semibold text-slate-800">Registrasi Material Baru</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Input item logistik pasokan vila baru ke sistem.</p>
                </div>
                <button onclick="toggleInventoryModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-200/50 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('hk.inventory.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Barang / Material</label>
                    <input type="text" name="item_name" placeholder="Contoh: Pool Towel Amber Gold XL" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-4" required>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kategori</label>
                        <select name="category" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-3 bg-white cursor-pointer">
                            <option value="towel">Towel</option>
                            <option value="linen">Linen</option>
                            <option value="guest_amenities">Guest Amenities</option>
                            <option value="office_amenities">Office Amenities</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Satuan Unit</label>
                        <input type="text" name="unit" placeholder="pcs, pack, roll" value="pcs" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-4" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Stok Layak (Good)</label>
                        <input type="number" name="stock_good" value="0" min="0" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-4" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Stok Rusak (Damaged)</label>
                        <input type="number" name="stock_damaged" value="0" min="0" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-4" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan / Lokasi Rak (Opsional)</label>
                    <textarea name="remarks" rows="2" placeholder="Contoh: Disimpan di Linen Room Utama, Rak B-3" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 text-sm py-2.5 px-4"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100">
                    <button type="button" onclick="toggleInventoryModal()" class="px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md shadow-indigo-600/10 transition active:scale-[0.98]">Simpan Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= JAVASCRIPT CATEGORY CONTROL FILTER ================= -->
    <script>
        function toggleInventoryModal() {
            const modal = document.getElementById('inventoryModal');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function filterCategory(category) {
            // 1. Mengubah Visual Tombol Tab yang Aktif
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-slate-900', 'text-white', 'shadow-sm');
                btn.classList.add('text-slate-500', 'hover:text-slate-800', 'hover:bg-slate-50');
            });
            const activeTab = document.getElementById(`tab-${category}`);
            activeTab.classList.remove('text-slate-500', 'hover:text-slate-800', 'hover:bg-slate-50');
            activeTab.classList.add('bg-slate-900', 'text-white', 'shadow-sm');

            // 2. Filter Baris Tabel Logistik
            const rows = document.querySelectorAll('.inventory-row');
            let foundCount = 0;

            rows.forEach(row => {
                if (category === 'ALL' || row.getAttribute('data-cat') === category) {
                    row.style.display = '';
                    foundCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // 3. Menangani Teks Jika Kategori yang Dipilih Kosong
            const noInventoryRow = document.getElementById('no-inventory-row');
            if (foundCount === 0) {
                if (!noInventoryRow) {
                    const tbody = document.getElementById('inventory-table-body');
                    const emptyRow = document.createElement('tr');
                    emptyRow.id = 'no-inventory-row';
                    emptyRow.innerHTML = `<td colspan="6" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30 rounded-b-2xl">Belum ada item terdaftar khusus untuk kategori ${category.replace('_', ' ')}.</td>`;
                    tbody.appendChild(emptyRow);
                } else {
                    noInventoryRow.style.display = '';
                }
            } else if (noInventoryRow) {
                noInventoryRow.style.display = 'none';
            }
        }
    </script>
</x-app-layout>