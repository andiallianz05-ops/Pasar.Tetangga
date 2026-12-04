<div>
    <div class="mb-6">
        <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1.5">
            <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
            </svg>
            <span>Kecerdasan Buatan Terintegrasi</span>
        </span>
        <h1 class="text-2xl font-black text-slate-900 mt-1">Asisten AI Pembuat Deskripsi Produk</h1>
        <p class="text-sm text-slate-500 mt-0.5">Bantu produk UMKM Anda tampil lebih menarik, profesional, dan meyakinkan bagi calon pembeli.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Input Form -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center justify-between">
                <span>1. Data Fakta Produk</span>
                <span class="text-xs font-normal text-slate-400">Sumber Akurasi AI</span>
            </h2>

            <form wire:submit="generate" class="space-y-4">
                <div>
                    <label for="nama_produk" class="block text-xs font-bold text-slate-700">Nama Produk <span class="text-rose-500">*</span></label>
                    <input 
                        wire:model="nama_produk" 
                        id="nama_produk" 
                        type="text" 
                        placeholder="Contoh: Kopi Robusta Lereng Gunung 250gr"
                        class="mt-1 block w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('nama_produk') border-rose-500 @enderror"
                    >
                    @error('nama_produk')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kategori" class="block text-xs font-bold text-slate-700">Kategori <span class="text-rose-500">*</span></label>
                    <select 
                        wire:model="kategori" 
                        id="kategori" 
                        class="mt-1 block w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('kategori') border-rose-500 @enderror"
                    >
                        <option value="">Pilih Kategori...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->nama_kategori }}">{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fakta_produk" class="block text-xs font-bold text-slate-700">Informasi & Keunggulan Faktual Produk <span class="text-rose-500">*</span></label>
                    <textarea 
                        wire:model="fakta_produk" 
                        id="fakta_produk" 
                        rows="4" 
                        placeholder="Contoh: Biji kopi petik merah dari petani lokal, roasting medium dark, aroma cokelat kacang gurih, tanpa bahan campuran jagung."
                        class="mt-1 block w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('fakta_produk') border-rose-500 @enderror"
                    ></textarea>
                    <p class="text-[10px] text-slate-400 mt-1">Sebutkan bahan, proses pembuatan, atau tekstur. AI tidak akan mengarang fakta di luar yang Anda sebutkan.</p>
                    @error('fakta_produk')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="target_audiens" class="block text-xs font-bold text-slate-700">Target Konsumen / Situasi Konsumsi (Opsional)</label>
                    <input 
                        wire:model="target_audiens" 
                        id="target_audiens" 
                        type="text" 
                        placeholder="Contoh: Pekerja kantoran, penikmat kopi tubruk, santai pagi hari"
                        class="mt-1 block w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition"
                    >
                </div>

                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-sm font-bold rounded-xl shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="generate">✨ Susun Deskripsi dengan AI</span>
                        <span wire:loading wire:target="generate" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Sedang Merangkai Kata...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Output Result -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col">
            <h2 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center justify-between">
                <span>2. Hasil Deskripsi AI</span>
                @if($generationSource)
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800">
                        {{ $generationSource === 'remote_ai' ? 'Gemini AI Online' : 'Generator Cerdas Lokal' }}
                    </span>
                @endif
            </h2>

            @if($statusMessage)
                <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $statusMessage }}</span>
                </div>
            @endif

            @error('aiError')
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800">
                    {{ $message }}
                </div>
            @enderror

            <div class="flex-1 flex flex-col justify-between">
                @if($generatedDescription)
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Teks Deskripsi (Dapat langsung disalin atau diedit):</label>
                        <textarea 
                            wire:model="generatedDescription" 
                            rows="12" 
                            class="w-full p-4 text-sm rounded-xl border border-slate-300 bg-slate-50/50 focus:ring-2 focus:ring-emerald-500 focus:bg-white leading-relaxed font-sans"
                        ></textarea>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-3">
                        <button 
                            type="button" 
                            onclick="navigator.clipboard.writeText(@this.generatedDescription); alert('Deskripsi disalin ke clipboard!');" 
                            class="px-4 py-2 border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl transition"
                        >
                            📋 Salin Teks
                        </button>
                        <button 
                            type="button" 
                            wire:click="createProductFromThis"
                            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition"
                        >
                            + Buka Form Tambah Produk dengan Draf Ini
                        </button>
                    </div>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center py-16 text-center text-slate-400">
                        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center text-2xl text-slate-300 mb-3">
                            ✨
                        </div>
                        <p class="text-sm font-semibold text-slate-600">Belum ada draf yang digenerate</p>
                        <p class="text-xs text-slate-400 max-w-xs mt-1">Masukkan nama, kategori, dan keunggulan produk di formulir sebelah kiri lalu klik tombol generate.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
