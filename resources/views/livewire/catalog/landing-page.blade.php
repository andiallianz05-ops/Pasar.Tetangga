<div>
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-b from-emerald-50/70 via-white to-slate-50 py-16 sm:py-24 overflow-hidden border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100/80 text-emerald-800 mb-4 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>Platform Direktori UMKM Cerdas Terintegrasi AI</span>
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight">
                    Temukan Produk Terbaik dari <span class="text-emerald-600">Tetangga Sekitar</span>
                </h1>

                <p class="mt-4 sm:mt-6 text-base sm:text-lg text-slate-600 leading-relaxed">
                    Dukung kebangkitan usaha mikro dan kecil di lingkungan Anda. Belanja aneka kuliner, camilan, kerajinan, dan produk kreatif langsung dari tangan perajin lokal tanpa perantara.
                </p>

                <!-- Search Bar Container -->
                <form wire:submit="submitSearch" class="mt-8 sm:mt-10 max-w-2xl mx-auto">
                    <div class="flex flex-col sm:flex-row gap-2 bg-white p-2 rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input 
                                wire:model="search" 
                                type="text" 
                                placeholder="Cari misal: Gudeg, Keripik Pisang, Tas Anyam, dsb..."
                                class="w-full pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 border-0 focus:ring-0 focus:outline-hidden"
                            >
                        </div>
                        <button 
                            type="submit" 
                            class="px-7 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-md shadow-emerald-600/25 transition cursor-pointer"
                        >
                            Cari Produk
                        </button>
                    </div>
                </form>

                <!-- Micro Stats Bar -->
                <div class="mt-10 grid grid-cols-3 gap-4 max-w-xl mx-auto pt-8 border-t border-slate-200/60 text-center">
                    <div>
                        <span class="block text-2xl font-black text-slate-900">{{ $stats['totalUmkm'] }}+</span>
                        <span class="text-xs text-slate-500 font-medium">UMKM Terdaftar</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-black text-emerald-600">{{ $stats['totalProducts'] }}+</span>
                        <span class="text-xs text-slate-500 font-medium">Produk Siap Pesan</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-black text-slate-900">{{ $stats['totalCategories'] }}</span>
                        <span class="text-xs text-slate-500 font-medium">Kategori Pilihan</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Kategori Unggulan -->
    <section class="py-14 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2">
                <div>
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Jelajahi Berdasarkan Kategori</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Kategori Pilihan Warga</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 transition">
                    Lihat Seluruh Katalog →
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $cat)
                    <a href="{{ route('catalog.index', ['category' => $cat->id]) }}" class="group p-4 bg-slate-50 hover:bg-emerald-50/70 border border-slate-200 hover:border-emerald-300 rounded-2xl transition text-center flex flex-col items-center justify-center">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-xs group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition flex items-center justify-center text-emerald-700 text-xl font-bold mb-2">
                            🏷️
                        </div>
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-emerald-900 line-clamp-1">{{ $cat->nama_kategori }}</h3>
                        <span class="text-[11px] text-slate-400 group-hover:text-emerald-700 mt-0.5">{{ $cat->products_count }} Produk</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section Produk Pilihan Terbaru -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-2">
                <div>
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Katalog Unggulan</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Produk Terbaru dari UMKM Lokal</h2>
                    <p class="text-sm text-slate-500 mt-1">Diproduksi secara segar dan autentik oleh tetangga di sekitar kita</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 transition">
                    Lihat Semua Produk ({{ $stats['totalProducts'] }}) →
                </a>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($featuredProducts as $item)
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:border-emerald-200 transition-all duration-200 flex flex-col justify-between overflow-hidden group">
                        <div>
                            <!-- Product Image & Badges -->
                            <div class="relative h-48 bg-slate-100 overflow-hidden">
                                @if($item->foto_produk)
                                    <img src="{{ asset('storage/' . $item->foto_produk) }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-10 h-10 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-[10px]">Produk Lokal</span>
                                    </div>
                                @endif

                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-slate-900/80 text-white backdrop-blur-xs">
                                        {{ $item->category?->nama_kategori }}
                                    </span>
                                </div>

                                <!-- Favorite Button -->
                                <button 
                                    wire:click="toggleFavorite({{ $item->id }})" 
                                    class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center shadow-xs transition hover:scale-110 cursor-pointer"
                                    title="Simpan ke Favorit"
                                >
                                    @if($this->isFavorited($item->id))
                                        <svg class="w-4 h-4 text-rose-500 fill-current" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-slate-400 hover:text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    @endif
                                </button>
                            </div>

                            <!-- Content -->
                            <div class="p-4 sm:p-5">
                                <a href="{{ route('catalog.umkm', $item->umkm_id) }}" class="text-[11px] font-semibold text-emerald-700 hover:underline block truncate mb-1">
                                    🏪 {{ $item->umkm?->nama_usaha }}
                                </a>

                                <a href="{{ route('catalog.detail', $item->id) }}" class="block">
                                    <h3 class="font-extrabold text-slate-900 group-hover:text-emerald-700 transition line-clamp-1 text-sm sm:text-base">
                                        {{ $item->nama_produk }}
                                    </h3>
                                </a>

                                <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $item->deskripsi }}
                                </p>

                                <div class="mt-3">
                                    <span class="text-base font-black text-slate-900">{{ $item->formatted_harga }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer / Action -->
                        <div class="p-4 pt-0">
                            <a 
                                href="{{ $item->whats_app_url }}" 
                                target="_blank"
                                class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition border border-emerald-200 hover:border-emerald-600"
                            >
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                                <span>Pesan via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400">
                        Belum ada produk yang dipublikasikan saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Section Mitra UMKM Berdaya -->
    <section class="py-16 bg-white border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Komunitas Penjual</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Dukung UMKM di Lingkungan Kita</h2>
                <p class="text-sm text-slate-500 mt-1">Setiap pembelian Anda membantu memutar roda perekonomian keluarga lokal</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredUmkms as $store)
                    <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-emerald-50/30 transition text-center flex flex-col items-center justify-between">
                        <div>
                            <div class="w-16 h-16 rounded-2xl bg-white shadow-xs border border-slate-200 overflow-hidden flex items-center justify-center mx-auto mb-3">
                                @if($store->foto_usaha)
                                    <img src="{{ asset('storage/' . $store->foto_usaha) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-2xl">🏪</span>
                                @endif
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base">{{ $store->nama_usaha }}</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">{{ $store->deskripsi }}</p>
                            <span class="inline-block mt-2 text-xs font-bold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full">
                                {{ $store->products_count }} Produk
                            </span>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-200/60 w-full">
                            <a href="{{ route('catalog.umkm', $store->id) }}" class="text-xs font-bold text-slate-700 hover:text-emerald-700 block">
                                Kunjungi Toko →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Call to Action Section: Daftar Penjual -->
    <section class="py-16 bg-gradient-to-r from-emerald-800 to-teal-900 text-white relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-emerald-300 bg-emerald-950/60 px-3 py-1 rounded-full mb-3">
                Gratis & Terbuka untuk Seluruh UMKM
            </span>
            <h2 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight">
                Punya Usaha Rumahan atau Produk Unggulan?
            </h2>
            <p class="mt-4 text-emerald-100 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Bergabunglah bersama ratusan pelaku usaha lainnya di PasarTetangga. Manfaatkan Asisten AI untuk menyusun kata promosi produk yang memikat secara cuma-cuma.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('register') }}" class="px-8 py-3.5 bg-white text-emerald-900 hover:bg-emerald-50 rounded-xl text-sm font-bold shadow-lg shadow-emerald-950/40 transition">
                    Daftarkan Usaha Sekarang (Gratis)
                </a>
                <a href="{{ route('catalog.index') }}" class="px-8 py-3.5 bg-emerald-700/60 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold border border-emerald-500/50 transition">
                    Jelajahi Katalog Publik
                </a>
            </div>
        </div>
    </section>
</div>
