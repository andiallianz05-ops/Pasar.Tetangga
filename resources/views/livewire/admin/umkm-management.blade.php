<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Data UMKM & Penjual Mitra</h1>
            <p class="text-sm text-slate-500 mt-0.5">Daftar entitas usaha mikro dan kecil yang terdaftar di PasarTetangga</p>
        </div>
        <div class="relative sm:w-72">
            <input 
                wire:model.live.debounce.300ms="search" 
                type="text" 
                placeholder="Cari UMKM, pemilik, alamat..." 
                class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500"
            >
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Nama Usaha / Toko</th>
                        <th class="py-3.5 px-4">Pemilik Akun</th>
                        <th class="py-3.5 px-4">No. WhatsApp</th>
                        <th class="py-3.5 px-4">Alamat Usaha</th>
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($umkms as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $item->nama_usaha }}</div>
                                <div class="text-[11px] text-slate-400">Terdaftar {{ $item->created_at->format('d M Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                <div class="font-semibold text-slate-800">{{ $item->user?->name }}</div>
                                <div class="text-slate-400">{{ $item->user?->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-emerald-700">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->no_telepon) }}" target="_blank" class="hover:underline flex items-center gap-1">
                                    <span>📱 {{ $item->no_telepon }}</span>
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 max-w-xs">
                                {{ $item->alamat }}
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold">
                                    {{ $item->products_count }} Produk
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('catalog.umkm', $item->id) }}" target="_blank" class="px-2.5 py-1 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition">
                                    Lihat Profil Publik
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada data UMKM yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $umkms->links() }}
        </div>
    </div>
</div>
