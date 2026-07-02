<x-app-layout>
    <div class="py-8 px-6" x-data="{ activeTab: 'all' }">
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="font-serif text-2xl font-semibold text-slate-800">Asset Inventory</h2>
                <p class="text-sm text-slate-500">Manajemen perangkat, inventaris IT, dan status aset.</p>
            </div>
            <button onclick="document.getElementById('assetModal').classList.remove('hidden')" 
                    class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
                + Tambah Aset
            </button>
        </div>

        <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
            @foreach(['all', 'network', 'pc', 'stb', 'tv', 'printer'] as $cat)
                <button @click="activeTab = '{{ $cat }}'" 
                        :class="activeTab === '{{ $cat }}' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-1.5 rounded-full text-xs font-bold transition uppercase">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Nama Aset</th>
                        <th class="px-6 py-4 text-left">Serial Number</th>
                        <th class="px-6 py-4 text-left">Lokasi</th>
                        <th class="px-6 py-4 text-center">Qty</th>
                        <th class="px-6 py-4 text-left">Remark (User)</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($assets as $asset)
                    <tr x-show="activeTab === 'all' || activeTab === '{{ strtolower($asset->category) }}'"
                        class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-bold text-slate-700">{{ $asset->name }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $asset->serial_number }}</td>
                        <td class="px-6 py-4">{{ $asset->location ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">{{ $asset->qty }}</td>
                        <td class="px-6 py-4 italic text-slate-500">{{ $asset->remark ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded text-[10px] font-bold 
                                {{ $asset->status == 'active' ? 'bg-green-100 text-green-600' : 
                                  ($asset->status == 'maintenance' ? 'bg-yellow-100 text-yellow-600' : 'bg-red-100 text-red-600') }}">
                                {{ strtoupper($asset->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="assetModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-2xl w-full max-w-lg shadow-2xl">
            <h3 class="font-bold text-lg mb-4 text-slate-800">Tambah Aset Baru</h3>
            <form action="{{ route('it.assets.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" name="name" placeholder="Nama Aset" class="p-2 border rounded-lg col-span-2" required>
                    <input type="text" name="serial_number" placeholder="Serial Number" class="p-2 border rounded-lg" required>
                    
                    <select name="category" class="p-2 border rounded-lg">
                        <option value="network">Network</option>
                        <option value="pc">PC</option>
                        <option value="stb">STB</option>
                        <option value="tv">TV</option>
                        <option value="printer">Printer</option>
                    </select>

                    <input type="text" name="location" placeholder="Lokasi" class="p-2 border rounded-lg">
                    <input type="number" name="qty" placeholder="Qty" class="p-2 border rounded-lg" value="1">
                    
                    <select name="status" class="p-2 border rounded-lg">
                        <option value="active">Active</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="broken">Broken</option>
                    </select>
                    
                    <input type="date" name="purchase_date" class="p-2 border rounded-lg" required>
                    <input type="text" name="remark" placeholder="User/Remark" class="p-2 border rounded-lg col-span-2">
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('assetModal').classList.add('hidden')" 
                            class="px-4 py-2 text-slate-500 hover:text-slate-700">Batal</button>
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-bold">Simpan Aset</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>