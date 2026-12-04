<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <!-- Header Page -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Katalog Produk UMKM</h1>
        <p class="text-sm text-slate-500 mt-1">Jelajahi dan temukan aneka produk lokal berkualitas dari penjual terpercaya di lingkungan sekitar</p>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs mb-8 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Search Input -->
            <div class="relative sm:col-span-2">
                <input 
                    wire:model.live.debounce.300ms="search" 
                    type="text" 
                    placeholder="Ketik nama produk, kata kunci bahan, atau nama toko..." 
                    class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- Sort By Select -->
            <div>
                <select 
                    wire:model.live="sort" 
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
                    <option value="latest">Urutan: Produk Terbaru</option>
                    <option value="price_asc">Harga: Termurah ke Tertinggi</option>
                    <option value="price_desc">Harga: Tertinggi ke Termurah</option>
                    <option value="name_asc">Nama: A - Z</option>
                </select>
            </div>
        </div>

        <!-- Category Pills Filter -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-1">
            <button 
                wire:click="selectCategory('')" 
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $category === '' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Semua Kategori
            </button>
            @foreach($categories as $cat)
                <button 
                    wire:click="selectCategory('{{ $cat->id }}')" 
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ $category == $cat->id ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                >
                    {{ $cat->nama_kategori }} ({{ $cat->products_count }})
                </button>
            @endforeach
        </div>

        @if($search || $category || $sort !== 'latest')
            <div class="pt-2 flex items-center justify-between text-xs text-slate-500 border-t border-slate-100">
                <span>Filter aktif diterapkan</span>
                <button wire:click="resetFilters" class="font-bold text-rose-600 hover:underline">
                    Reset Filter ✕
                </button>
            </div>
        @endif
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $item)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:border-emerald-200 transition-all duration-200 flex flex-col justify-between overflow-hidden group">
                <div>
                    <!-- Product Image -->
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

                    <!-- Details -->
                    <div class="p-4 sm:p-5">
                        <a href="{{ route('catalog.umkm', $item->umkm_id) }}" class="text-[11px] font-semibold text-emerald-700 hover:underline block truncate mb-1">
                            🏪 {{ $item->umkm?->nama_usaha }}
                        </a>

                        <a href="{{ route('catalog.detail', $item->id) }}" class="block">
                            <h3 class="font-extrabold text-slate-900 group-hover:text-emerald-700 transition line-clamp-1 text-base">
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

                <!-- Footer / WhatsApp Order Button -->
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
            <div class="col-span-full py-16 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                <svg class="mx-auto h-12 w-12 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="font-bold text-slate-700">Tidak ada produk yang cocok</p>
                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau ubah filter kategori.</p>
                <button wire:click="resetFilters" class="mt-4 px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold">
                    Tampilkan Semua Produk
                </button>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
