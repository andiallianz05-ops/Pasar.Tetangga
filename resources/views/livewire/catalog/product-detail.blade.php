<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <!-- Breadcrumb -->
    <nav class="flex text-xs font-semibold text-slate-500 mb-6 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-emerald-600 transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-emerald-600 transition">Katalog</a>
        <span>/</span>
        <a href="{{ route('catalog.index', ['category' => $product->category_id]) }}" class="hover:text-emerald-600 transition">
            {{ $product->category?->nama_kategori }}
        </a>
        <span>/</span>
        <span class="text-slate-800 truncate max-w-xs">{{ $product->nama_produk }}</span>
    </nav>

    <!-- Main Detail Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 bg-white p-6 sm:p-10 rounded-3xl border border-slate-200/80 shadow-xs">
        <!-- Photo Column -->
        <div class="lg:col-span-5">
            <div class="sticky top-24">
                <div class="relative h-80 sm:h-96 rounded-2xl bg-slate-100 overflow-hidden border border-slate-200">
                    @if($product->foto_produk)
                        <img src="{{ asset('storage/' . $product->foto_produk) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                            <svg class="w-16 h-16 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-xs">Foto Produk Asli UMKM</span>
                        </div>
                    @endif

                    <!-- Favorite Button Float -->
                    <button 
                        wire:click="toggleFavorite({{ $product->id }})" 
                        class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/95 backdrop-blur-xs flex items-center justify-center shadow-md transition hover:scale-110 cursor-pointer"
                        title="Simpan ke Favorit"
                    >
                        @if($this->isFavorited($product->id))
                            <svg class="w-5 h-5 text-rose-500 fill-current" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                            </svg>
                        @else
                            <svg class="w-5 h-5 text-slate-400 hover:text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        @endif
                    </button>
                </div>
            </div>
        </div>

        <!-- Information Column -->
        <div class="lg:col-span-7 flex flex-col justify-between">
            <div>
                <!-- Category Badge & Status -->
                <div class="flex items-center gap-2 mb-3">
                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">
                        {{ $product->category?->nama_kategori }}
                    </span>
                    @if(!$product->isPublished())
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800">
                            Pratinjau Toko (Status: {{ ucfirst($product->status) }})
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    {{ $product->nama_produk }}
                </h1>

                <div class="mt-4 p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100/80 flex items-baseline gap-2">
                    <span class="text-xs font-bold text-slate-500 uppercase">Harga:</span>
                    <span class="text-3xl font-black text-emerald-700">{{ $product->formatted_harga }}</span>
                    <span class="text-xs text-slate-400 ml-auto">Harga langsung dari perajin</span>
                </div>

                <!-- Description -->
                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2">Deskripsi Lengkap Produk</h3>
                    <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ $product->deskripsi }}
                    </div>
                </div>

                <!-- UMKM Store Info Box -->
                <div class="mt-8 p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 overflow-hidden flex items-center justify-center font-bold text-emerald-700 text-lg shrink-0">
                            @if($product->umkm?->foto_usaha)
                                <img src="{{ asset('storage/' . $product->umkm->foto_usaha) }}" class="w-full h-full object-cover">
                            @else
                                🏪
                            @endif
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Dijual Oleh:</span>
                            <a href="{{ route('catalog.umkm', $product->umkm_id) }}" class="font-extrabold text-slate-900 hover:text-emerald-600 transition text-base">
                                {{ $product->umkm?->nama_usaha }}
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">📍 {{ $product->umkm?->alamat }}</p>
                        </div>
                    </div>
                    <a href="{{ route('catalog.umkm', $product->umkm_id) }}" class="text-xs font-bold text-emerald-700 hover:underline shrink-0">
                        Lihat Profil Usaha →
                    </a>
                </div>
            </div>

            <!-- Direct Contact Button (WhatsApp) -->
            <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                <a 
                    href="{{ $product->whats_app_url }}" 
                    target="_blank"
                    class="flex-1 flex items-center justify-center gap-2.5 py-3.5 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition hover:scale-[1.01]"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Hubungi Penjual via WhatsApp</span>
                </a>

                <button 
                    wire:click="toggleFavorite({{ $product->id }})" 
                    class="px-5 py-3.5 rounded-2xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-sm flex items-center justify-center gap-2 transition cursor-pointer"
                >
                    @if($this->isFavorited($product->id))
                        <svg class="w-5 h-5 text-rose-500 fill-current" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                        </svg>
                        <span>Tersimpan di Favorit</span>
                    @else
                        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span>Tambah ke Favorit</span>
                    @endif
                </button>
            </div>
        </div>
    </div>

    <!-- Related Products Section -->
    @if($relatedProducts->count() > 0)
        <div class="mt-14">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Produk Terkait Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $item)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 flex flex-col justify-between">
                        <div>
                            <div class="h-40 rounded-xl bg-slate-100 overflow-hidden mb-3">
                                @if($item->foto_produk)
                                    <img src="{{ asset('storage/' . $item->foto_produk) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm line-clamp-1">{{ $item->nama_produk }}</h3>
                            <span class="text-xs font-extrabold text-emerald-700 block mt-1">{{ $item->formatted_harga }}</span>
                        </div>
                        <a href="{{ route('catalog.detail', $item->id) }}" class="mt-3 text-xs font-bold text-emerald-600 hover:underline">
                            Lihat Detail →
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
