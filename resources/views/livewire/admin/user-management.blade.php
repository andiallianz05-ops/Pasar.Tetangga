<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Data Pengguna Sistem</h1>
            <p class="text-sm text-slate-500 mt-0.5">Daftar seluruh akun pengguna yang terdaftar di platform PasarTetangga</p>
        </div>
        <div class="flex items-center gap-3">
            <select wire:model.live="role" class="px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Role</option>
                <option value="admin">Administrator</option>
                <option value="penjual">Penjual UMKM</option>
            </select>
            <div class="relative sm:w-64">
                <input 
                    wire:model.live.debounce.300ms="search" 
                    type="text" 
                    placeholder="Cari nama atau email..." 
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Nama Pengguna</th>
                        <th class="py-3.5 px-4">Alamat Email</th>
                        <th class="py-3.5 px-4">Role Akun</th>
                        <th class="py-3.5 px-4">Profil Usaha</th>
                        <th class="py-3.5 px-4">Tanggal Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $user->name }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                {{ $user->email }}
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @if($user->isAdmin())
                                    <span class="px-2.5 py-1 rounded-full font-bold bg-slate-900 text-white text-[11px]">
                                        Admin
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full font-bold bg-emerald-100 text-emerald-800 text-[11px]">
                                        Penjual UMKM
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium text-slate-700">
                                {{ $user->umkm?->nama_usaha ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">
                                {{ $user->created_at->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Tidak ada data pengguna yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>
