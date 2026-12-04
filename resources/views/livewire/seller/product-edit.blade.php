<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('seller.products.index') }}" class="text-xs font-semibold text-slate-500 hover:text-emerald-600 transition flex items-center gap-1 mb-1">
                ← Kembali ke Daftar Produk
            </a>
            <h1 class="text-2xl font-black text-slate-900">Edit Produk: {{ $product->nama_produk }}</h1>
        </div>
        <div>
            @if($product->isPublished())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    Status: Published (Tayang)
                </span>
            @elseif($product->isDraft())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                    Status: Menunggu Moderasi
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                    Status: Perlu Revisi / Ditolak
                </span>
            @endif
        </div>
    </div>

    @if($product->isRejected() && $product->rejection_reason)
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-800 flex items-start gap-3">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <p class="font-bold text-sm">Catatan Penolakan dari Admin:</p>
                <p class="mt-1">{{ $product->rejection_reason }}</p>
                <p class="mt-1 text-slate-600">Simpan perubahan Anda untuk mengirimkan kembali produk ini ke antrean moderasi admin.</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form Column -->
        <div class="lg:col-span-2">
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-xs">
                <form wire:submit="update" class="space-y-5">
                    <div>
                        <label for="nama_produk" class="block text-sm font-bold text-slate-800">Nama Produk <span class="text-rose-500">*</span></label>
                        <input 
                            wire:model="nama_produk" 
                            id="nama_produk" 
                            type="text" 
                            class="mt-1 block w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('nama_produk') border-rose-500 @enderror"
                        >
                        @error('nama_produk')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="category_id" class="block text-sm font-bold text-slate-800">Kategori <span class="text-rose-500">*</span></label>
                            <select 
                                wire:model="category_id" 
                                id="category_id" 
                                class="mt-1 block w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('category_id') border-rose-500 @enderror"
                            >
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="harga" class="block text-sm font-bold text-slate-800">Harga (Rupiah) <span class="text-rose-500">*</span></label>
                            <div class="mt-1 relative rounded-xl shadow-xs">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">
                                    Rp
                                </div>
                                <input 
                                    wire:model="harga" 
                                    id="harga" 
                                    type="number" 
                                    step="500" 
                                    class="block w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition @error('harga') border-rose-500 @enderror"
                                >
                            </div>
                            @error('harga')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi dengan tombol bantuan AI -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="deskripsi" class="block text-sm font-bold text-slate-800">Deskripsi Produk <span class="text-rose-500">*</span></label>
                            <button 
                                type="button" 
                                wire:click="openAiModal"
                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold rounded-lg shadow-sm shadow-emerald-500/20 transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-amber-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                                </svg>
                                <span>Bantu Tulis dengan AI ✨</span>
                            </button>
                        </div>
                        <textarea 
                            wire:model="deskripsi" 
                            id="deskripsi" 
                            rows="6" 
                            class="block w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('deskripsi') border-rose-500 @enderror"
                        ></textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Foto Produk Saat Ini & Ganti Foto -->
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Foto Produk</label>
                        <div class="flex items-center gap-4">
                            @if ($new_foto_produk)
                                <div class="relative w-24 h-24 rounded-xl overflow-hidden border border-emerald-300 shrink-0">
                                    <img src="{{ $new_foto_produk->temporaryUrl() }}" class="w-full h-full object-cover">
                                    <span class="absolute bottom-0 inset-x-0 bg-emerald-600 text-white text-[9px] text-center font-bold">Foto Baru</span>
                                </div>
                            @elseif($existingFoto)
                                <div class="relative w-24 h-24 rounded-xl overflow-hidden border border-slate-200 shrink-0">
                                    <img src="{{ asset('storage/' . $existingFoto) }}" class="w-full h-full object-cover">
                                    <span class="absolute bottom-0 inset-x-0 bg-slate-900/70 text-white text-[9px] text-center font-bold">Saat Ini</span>
                                </div>
                            @endif
                            <div class="flex-1">
                                <input 
                                    wire:model="new_foto_produk" 
                                    type="file" 
                                    accept="image/*"
                                    class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 transition cursor-pointer"
                                >
                                <p class="text-[11px] text-slate-400 mt-1">Pilih gambar baru jika ingin mengganti foto saat ini. Format JPG, PNG, WEBP (maks. 2MB).</p>
                            </div>
                        </div>
                        @error('new_foto_produk')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <a href="{{ route('seller.products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 transition">
                            Batal
                        </a>
                        <button 
                            type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-md shadow-emerald-600/20 transition disabled:opacity-50 flex items-center gap-2 cursor-pointer"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove wire:target="update">Perbarui Produk</span>
                            <span wire:loading wire:target="update" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Menyimpan...</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs text-xs text-slate-600 space-y-2">
                <h4 class="font-bold text-slate-800">Informasi Produk</h4>
                <p>ID Produk: #{{ $product->id }}</p>
                <p>Dibuat: {{ $product->created_at->format('d M Y, H:i') }}</p>
                <p>Terakhir Diubah: {{ $product->updated_at->format('d M Y, H:i') }}</p>
                @if($product->isPublished())
                    <a href="{{ route('catalog.detail', $product->id) }}" target="_blank" class="inline-block mt-2 font-bold text-emerald-600 hover:underline">
                        Lihat Halaman Publik →
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal AI Generator -->
    @if($showAiModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold">
                            ✨
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Asisten Pembuat Deskripsi AI</h3>
                            <p class="text-[11px] text-slate-400">Susun draf deskripsi faktual dan persuasif</p>
                        </div>
                    </div>
                    <button wire:click="closeAiModal" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                        ✕
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    @if($aiMessage)
                        <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800">
                            {{ $aiMessage }}
                        </div>
                    @endif

                    @error('aiError')
                        <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800">
                            {{ $message }}
                        </div>
                    @enderror

                    <div>
                        <label class="block text-xs font-bold text-slate-700">Fakta / Keunggulan Utama Produk <span class="text-rose-500">*</span></label>
                        <textarea 
                            wire:model="aiKeyFeatures" 
                            rows="3" 
                            placeholder="Contoh: Pisang kepok pilihan, cokelat tebal lumer, tanpa pengawet kimia, renyah tahan 3 bulan."
                            class="mt-1 block w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500"
                        ></textarea>
                        @error('aiKeyFeatures')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700">Target Pembeli (Opsional)</label>
                        <input 
                            wire:model="aiTargetAudience" 
                            type="text" 
                            placeholder="Contoh: Anak muda, keluarga, teman ngopi santai"
                            class="mt-1 block w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500"
                        >
                    </div>

                    <div>
                        <button 
                            type="button" 
                            wire:click="generateAiDescription"
                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                            wire:loading.attr="disabled"
                            wire:target="generateAiDescription"
                        >
                            <span wire:loading.remove wire:target="generateAiDescription">✨ Generate Deskripsi Sekarang</span>
                            <span wire:loading wire:target="generateAiDescription" class="flex items-center gap-2">
                                <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>AI sedang menyusun kata...</span>
                            </span>
                        </button>
                    </div>

                    <!-- AI Result Preview & Editable -->
                    @if($aiResultDescription)
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Hasil Draf AI (Dapat Anda sesuaikan di sini):</label>
                            <textarea 
                                wire:model="aiResultDescription" 
                                rows="5" 
                                class="w-full p-3 text-xs rounded-xl border border-emerald-300 bg-emerald-50/20 focus:ring-2 focus:ring-emerald-500 leading-relaxed font-sans"
                            ></textarea>

                            <div class="mt-3 flex justify-end gap-2">
                                <button 
                                    type="button" 
                                    wire:click="applyAiDescription"
                                    class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer"
                                >
                                    ✓ Terapkan ke Form Produk
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
