<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <span>Produk Favorit Saya</span>
                <span class="text-rose-500">❤️</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1">Daftar produk yang Anda simpan untuk dipesan sewaktu-waktu</p>
        </div>
        @if($favorites->count() > 0)
            <button 
                wire:click="clearAll" 
                wire:confirm="Kosongkan seluruh daftar favorit Anda?"
                class="px-4 py-2 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl border border-rose-200 transition"
            >
                Kosongkan Semua
            </button>
        @endif
    </div>

    @if($favorites->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($favorites as $item)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-lg transition flex flex-col justify-between overflow-hidden">
                    <div>
                        <div class="relative h-44 bg-slate-100 overflow-hidden">
                            @if($item->foto_produk)
                                <img src="{{ asset('storage/' . $item->foto_produk) }}" class="w-full h-full object-cover">
                            @endif
                            <div class="absolute top-2.5 left-2.5">
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-900/80 text-white">
                                    {{ $item->category?->nama_kategori }}
                                </span>
                            </div>
                            <button 
                                wire:click="removeFavorite({{ $item->id }})" 
                                class="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-white/90 text-rose-500 flex items-center justify-center shadow-xs hover:bg-rose-50"
                                title="Hapus dari Favorit"
                            >
                                ✕
                            </button>
                        </div>
                        <div class="p-4">
                            <span class="text-[11px] font-semibold text-emerald-700 block mb-1">
                                🏪 {{ $item->umkm?->nama_usaha }}
                            </span>
                            <a href="{{ route('catalog.detail', $item->id) }}" class="font-extrabold text-slate-900 hover:text-emerald-600 block line-clamp-1 text-sm">
                                {{ $item->nama_produk }}
                            </a>
                            <span class="text-sm font-black text-slate-900 block mt-1.5">{{ $item->formatted_harga }}</span>
                        </div>
                    </div>
                    <div class="p-4 pt-0">
                        <a 
                            href="{{ $item->whats_app_url }}" 
                            target="_blank"
                            class="w-full flex items-center justify-center gap-1.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs"
                        >
                            <span>Pesan via WhatsApp</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl p-12 sm:p-16 text-center border border-slate-200 max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-3xl mx-auto mb-4">
                ❤️
            </div>
            <h2 class="text-xl font-bold text-slate-900">Belum Ada Produk Favorit</h2>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                Anda dapat menandai produk yang Anda sukai dengan mengeklik ikon hati di katalog produk, baik sebagai pengunjung umum maupun saat login.
            </p>
            <div class="mt-6">
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold shadow-md shadow-emerald-600/20 hover:bg-emerald-700 transition">
                    Jelajahi Katalog Sekarang
                </a>
            </div>
        </div>
    @endif
</div>
