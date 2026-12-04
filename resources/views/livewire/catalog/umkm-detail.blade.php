<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <!-- UMKM Header Banner -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xs mb-10">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-emerald-50 border border-emerald-200 overflow-hidden flex items-center justify-center font-bold text-3xl text-emerald-700 shrink-0 shadow-xs">
                    @if($umkm->foto_usaha)
                        <img src="{{ asset('storage/' . $umkm->foto_usaha) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
                    @else
                        🏪
                    @endif
                </div>
                <div>
                    <span class="inline-block text-xs font-bold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full mb-1">
                        Mitra UMKM Terverifikasi
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $umkm->nama_usaha }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 flex items-center gap-1.5">
                        <span>📍 {{ $umkm->alamat }}</span>
                    </p>
                </div>
            </div>

            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $umkm->no_telepon);
                if (str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                }
                $waMsg = urlencode("Halo {$umkm->nama_usaha}, saya melihat profil toko Anda di PasarTetangga.");
            @endphp
            <a 
                href="https://wa.me/{{ $cleanPhone }}?text={{ $waMsg }}" 
                target="_blank"
                class="inline-flex items-center gap-2 py-3 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition shrink-0"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                </svg>
                <span>Hubungi Penjual</span>
            </a>
        </div>

        @if($umkm->deskripsi)
            <div class="mt-6 pt-6 border-t border-slate-100 text-xs sm:text-sm text-slate-600 leading-relaxed max-w-3xl">
                {{ $umkm->deskripsi }}
            </div>
        @endif
    </div>

    <!-- Store Products -->
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-900">Katalog Produk Toko Ini ({{ $products->count() }})</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $item)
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
                        </div>
                        <div class="p-4">
                            <a href="{{ route('catalog.detail', $item->id) }}" class="font-extrabold text-slate-900 hover:text-emerald-600 block line-clamp-1 text-sm">
                                {{ $item->nama_produk }}
                            </a>
                            <span class="text-sm font-black text-emerald-700 block mt-1">{{ $item->formatted_harga }}</span>
                        </div>
                    </div>
                    <div class="p-4 pt-0">
                        <a 
                            href="{{ $item->whats_app_url }}" 
                            target="_blank"
                            class="w-full flex items-center justify-center gap-1.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition border border-emerald-200"
                        >
                            <span>Pesan Sekarang</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                    Toko ini belum memiliki produk yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</div>
