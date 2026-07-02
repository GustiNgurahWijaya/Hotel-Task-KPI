<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 selection:bg-transparent">
            <div>
                <h2 class="font-serif font-semibold text-2xl text-slate-800 leading-tight">
                    User & Employee Management
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Pusat kendali data akun karyawan, hak akses departemen operasional, dan otoritas level akses.</p>
            </div>

            {{-- TAMBAHKAN KONDISI INI: Tombol hanya muncul jika role adalah superadmin --}}
            @if(Auth::user()->role === 'superadmin')
            <button onclick="toggleUserModal()" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-sm shadow-md shadow-amber-500/10 transition active:scale-[0.98]">
                + Registrasi Karyawan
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

        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/60 w-full">
            <div class="p-2 text-gray-900 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4 w-3/12">Nama Lengkap Karyawan</th>
                            <th class="px-6 py-4 w-3/12">Alamat Email (Username)</th>
                            <th class="px-4 py-4 text-center w-2/12">Otoritas Opsi (Role)</th>
                            <th class="px-4 py-4 text-center w-2/12">Departemen</th>
                            <th class="px-6 py-4 text-center w-2/12">Tanggal Bergabung</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50/50 transition duration-150">
                            <td class="px-6 py-4 font-semibold text-slate-800 text-base tracking-tight">
                                {{ $user->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 font-medium">
                                {{ $user->email }}
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border
                                        {{ $user->role == 'superadmin' ? 'bg-rose-50 text-rose-700 border-rose-200/60' : '' }}
                                        {{ $user->role == 'manager' ? 'bg-amber-50 text-amber-700 border-amber-200/60' : '' }}
                                        {{ $user->role == 'staff' ? 'bg-slate-50 text-slate-600 border-slate-200/60' : '' }}
                                    ">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                        {{ $user->department == 'HK' ? 'bg-indigo-50 text-indigo-700 border border-indigo-100' : '' }}
                                        {{ $user->department == 'ADMIN' ? 'bg-slate-900 text-amber-400 shadow-sm' : '' }}
                                        {{ !in_array($user->department, ['HK', 'ADMIN']) ? 'bg-slate-100 text-slate-600 border border-slate-200' : '' }}
                                    ">
                                    {{ $user->department ?? 'General' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-xs text-slate-400 font-medium">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="userModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm hidden justify-center items-center z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 overflow-hidden border border-slate-100 transform scale-95 transition-all">

            <div class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="text-lg font-serif font-semibold text-amber-400">Registrasi Akun Karyawan</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Daftarkan staff baru beserta otoritas dan wilayah kerja departemen.</p>
                </div>
                <button onclick="toggleUserModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.user.store') }}" method="POST" class="p-6 space-y-4 bg-slate-50/50">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Contoh: Putu Wahyu" class="w-full border-slate-200 rounded-xl text-sm py-2.5 px-4 focus:ring-amber-500 text-slate-800 font-medium" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email (Username)</label>
                    <input type="email" name="email" placeholder="Contoh: putu@aryavillasubud.com" class="w-full border-slate-200 rounded-xl text-sm py-2.5 px-4 focus:ring-amber-500 text-slate-800" required>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Password Acak Awal</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter rahasia" class="w-full border-slate-200 rounded-xl text-sm py-2.5 px-4 focus:ring-amber-500 text-slate-800" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tingkat Hak Akses (Role)</label>
                        <select name="role" class="w-full border-slate-200 rounded-xl text-sm py-2.5 px-3 bg-white cursor-pointer focus:ring-amber-500 font-bold text-slate-700" required>
                            <option value="staff" selected>Staff Lapangan</option>
                            <option value="manager">Manager / Supervisor</option>
                            <option value="superadmin">Superadmin System</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Departemen Kerja</label>
                        <select name="department" class="w-full border-slate-200 rounded-xl text-sm py-2.5 px-3 bg-white cursor-pointer focus:ring-amber-500 font-bold text-slate-700" required>
                            <option value="HK">Housekeeping (HK)</option>
                            <option value="FO">Front Office (FO)</option>
                            <option value="FB">Food & Beverage (FB)</option>
                            <option value="ENG">Engineering (ENG)</option>
                            <option value="IT">Information Technology (IT)</option>
                            <option value="DM">Duty Manager (DM)</option>
                            <option value="ADMIN">System Administrator</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100 shrink-0">
                    <button type="button" onclick="toggleUserModal()" class="px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs shadow-md transition active:scale-[0.98]">Simpan Karyawan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleUserModal() {
            const modal = document.getElementById('userModal');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }
    </script>
</x-app-layout>