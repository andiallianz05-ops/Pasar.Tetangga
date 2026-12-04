<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Moderasi & Kurasi Produk</h1>
            <p class="text-sm text-slate-500 mt-0.5">Tinjau kelayakan informasi, kejelasan foto, dan deskripsi produk UMKM sebelum dipublikasikan</p>
        </div>
    </div>

    <!-- Filter Tabs & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs mb-6 space-y-3 sm:space-y-0 sm:flex sm:items-center sm:justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
            <button 
                wire:click="$set('status', 'draft')" 
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === 'draft' ? 'bg-amber-500 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Menunggu Antrean ({{ $counts['draft'] }})
            </button>
            <button 
                wire:click="$set('status', 'published')" 
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === 'published' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Disetujui ({{ $counts['published'] }})
            </button>
            <button 
                wire:click="$set('status', 'rejected')" 
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === 'rejected' ? 'bg-rose-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Ditolak ({{ $counts['rejected'] }})
            </button>
            <button 
                wire:click="$set('status', '')" 
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === '' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
                Semua Produk ({{ $counts['all'] }})
            </button>
        </div>

        <!-- Search Input -->
        <div class="relative sm:w-72">
            <input 
                wire:model.live.debounce.300ms="search" 
                type="text" 
                placeholder="Cari produk atau toko UMKM..." 
                class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500"
            >
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Product Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($products as $prod)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col justify-between hover:border-slate-300 transition">
                <div>
                    <!-- Product Header / Image & Status Badge -->
                    <div class="relative h-44 bg-slate-100 overflow-hidden">
                        @if($prod->foto_produk)
                            <img src="{{ asset('storage/' . $prod->foto_produk) }}" alt="{{ $prod->nama_produk }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                                <svg class="w-10 h-10 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[11px]">Tanpa Foto Produk</span>
                            </div>
                        @endif

                        <div class="absolute top-3 left-3">
                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-slate-900/80 text-white backdrop-blur-xs">
                                {{ $prod->category?->nama_kategori }}
                            </span>
                        </div>

                        <div class="absolute top-3 right-3">
                            @if($prod->isPublished())
                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-emerald-600 text-white shadow-xs">
                                    ✓ Disetujui
                                </span>
                            @elseif($prod->isDraft())
                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-amber-500 text-white shadow-xs">
                                    ⏳ Menunggu
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-rose-600 text-white shadow-xs">
                                    ✕ Ditolak
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Details Content -->
                    <div class="p-5">
                        <div class="text-xs text-slate-500 font-semibold mb-1 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>{{ $prod->umkm?->nama_usaha ?? 'Tanpa UMKM' }}</span>
                        </div>

                        <h3 class="text-base font-bold text-slate-900 line-clamp-1">{{ $prod->nama_produk }}</h3>
                        <p class="text-sm font-extrabold text-emerald-700 mt-1">{{ $prod->formatted_harga }}</p>

                        <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">
                            {{ $prod->deskripsi }}
                        </p>

                        @if($prod->isRejected() && $prod->rejection_reason)
                            <div class="mt-3 p-2.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800">
                                <strong>Alasan Penolakan:</strong> {{ $prod->rejection_reason }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="p-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-2">
                    <button 
                        wire:click="inspect({{ $prod->id }})" 
                        class="px-3 py-1.5 text-xs font-bold text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer"
                    >
                        🔍 Detail
                    </button>

                    <div class="flex items-center gap-1.5">
                        @if(!$prod->isPublished())
                            <button 
                                wire:click="approve({{ $prod->id }})" 
                                class="px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition cursor-pointer"
                            >
                                Setujui
                            </button>
                        @endif

                        @if(!$prod->isRejected())
                            <button 
                                wire:click="openRejectModal({{ $prod->id }})" 
                                class="px-3 py-1.5 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl transition cursor-pointer"
                            >
                                Tolak
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                <svg class="mx-auto h-12 w-12 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="font-bold text-slate-700">Tidak ada produk dalam antrean ini</p>
                <p class="text-xs text-slate-400 mt-1">Semua produk pada filter ini sudah diperiksa dengan baik.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>

    <!-- Modal Penolakan Produk -->
    @if($showRejectModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
                <h3 class="text-base font-bold text-slate-900">Tolak Produk & Berikan Catatan Perbaikan</h3>
                <p class="text-xs text-slate-500 mt-1">Alasan penolakan akan disampaikan secara transparan kepada penjual agar dapat diperbaiki.</p>

                <div class="mt-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Penolakan <span class="text-rose-500">*</span></label>
                    <textarea 
                        wire:model="rejectionReason" 
                        rows="4" 
                        placeholder="Contoh: Foto produk buram, harga tidak realistis, atau deskripsi melanggar aturan."
                        class="w-full p-3 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-rose-500"
                    ></textarea>
                    @error('rejectionReason')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5 flex justify-end gap-2.5">
                    <button wire:click="closeRejectModal" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">
                        Batal
                    </button>
                    <button wire:click="submitReject" class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-xs">
                        Konfirmasi Tolak
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Detail Inspeksi Produk -->
    @if($showInspectModal && $inspectingProduct)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Pemeriksaan Moderasi</span>
                        <h2 class="text-xl font-black text-slate-900 mt-0.5">{{ $inspectingProduct->nama_produk }}</h2>
                    </div>
                    <button wire:click="closeInspect" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                        ✕
                    </button>
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        @if($inspectingProduct->foto_produk)
                            <img src="{{ asset('storage/' . $inspectingProduct->foto_produk) }}" class="w-full h-64 object-cover rounded-2xl border border-slate-200">
                        @else
                            <div class="w-full h-64 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                Tanpa Foto
                            </div>
                        @endif
                    </div>
                    <div class="space-y-3 text-xs text-slate-600">
                        <div>
                            <span class="font-bold text-slate-800 block">Kategori:</span>
                            <span>{{ $inspectingProduct->category?->nama_kategori }}</span>
                        </div>
                        <div>
                            <span class="font-bold text-slate-800 block">Harga:</span>
                            <span class="text-base font-extrabold text-emerald-700">{{ $inspectingProduct->formatted_harga }}</span>
                        </div>
                        <div>
                            <span class="font-bold text-slate-800 block">Nama UMKM:</span>
                            <span>{{ $inspectingProduct->umkm?->nama_usaha }}</span>
                        </div>
                        <div>
                            <span class="font-bold text-slate-800 block">WhatsApp:</span>
                            <span>{{ $inspectingProduct->umkm?->no_telepon }}</span>
                        </div>
                        <div>
                            <span class="font-bold text-slate-800 block">Alamat Usaha:</span>
                            <span>{{ $inspectingProduct->umkm?->alamat }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100">
                    <span class="font-bold text-xs text-slate-800 block mb-1">Deskripsi Produk:</span>
                    <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-700 whitespace-pre-line leading-relaxed">
                        {{ $inspectingProduct->deskripsi }}
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button wire:click="closeInspect" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">
                        Tutup
                    </button>
                    <div class="flex gap-2">
                        <button wire:click="openRejectModal({{ $inspectingProduct->id }})" class="px-4 py-2 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl border border-rose-200">
                            Tolak Produk
                        </button>
                        <button wire:click="approve({{ $inspectingProduct->id }})" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs">
                            Setujui & Publikasikan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
