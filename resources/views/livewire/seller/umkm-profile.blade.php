<div>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-900">Profil Usaha UMKM</h1>
        <p class="text-sm text-slate-500 mt-0.5">Informasi profil ini akan ditampilkan secara publik di katalog dan detail produk</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-xs">
                <form wire:submit="save" class="space-y-5">
                    <div>
                        <label for="nama_usaha" class="block text-sm font-bold text-slate-800">Nama Usaha / Merk Dagang <span class="text-rose-500">*</span></label>
                        <input 
                            wire:model="nama_usaha" 
                            id="nama_usaha" 
                            type="text" 
                            class="mt-1 block w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('nama_usaha') border-rose-500 @enderror"
                        >
                        @error('nama_usaha')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_telepon" class="block text-sm font-bold text-slate-800">Nomor WhatsApp Aktif <span class="text-rose-500">*</span></label>
                        <div class="mt-1 relative rounded-xl shadow-xs">
                            <input 
                                wire:model="no_telepon" 
                                id="no_telepon" 
                                type="text" 
                                placeholder="08xxxxxxxxxx"
                                class="block w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition @error('no_telepon') border-rose-500 @enderror"
                            >
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500">Nomor ini digunakan tombol "Hubungi Penjual via WhatsApp" di katalog.</p>
                        @error('no_telepon')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-bold text-slate-800">Deskripsi Singkat Usaha</label>
                        <textarea 
                            wire:model="deskripsi" 
                            id="deskripsi" 
                            rows="4" 
                            placeholder="Ceritakan latar belakang usaha, nilai keaslian produk, atau komitmen mutu Anda..."
                            class="mt-1 block w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('deskripsi') border-rose-500 @enderror"
                        ></textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat" class="block text-sm font-bold text-slate-800">Alamat Tempat Usaha <span class="text-rose-500">*</span></label>
                        <textarea 
                            wire:model="alamat" 
                            id="alamat" 
                            rows="3" 
                            class="mt-1 block w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('alamat') border-rose-500 @enderror"
                        ></textarea>
                        @error('alamat')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Foto/Logo Usaha -->
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Logo atau Foto Tempat Usaha</label>
                        <div class="flex items-center gap-4">
                            @if ($new_foto_usaha)
                                <div class="relative w-20 h-20 rounded-2xl overflow-hidden border border-emerald-300 shrink-0">
                                    <img src="{{ $new_foto_usaha->temporaryUrl() }}" class="w-full h-full object-cover">
                                </div>
                            @elseif($existingFoto)
                                <div class="relative w-20 h-20 rounded-2xl overflow-hidden border border-slate-200 shrink-0">
                                    <img src="{{ asset('storage/' . $existingFoto) }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-20 h-20 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 font-bold shrink-0">
                                    Logo
                                </div>
                            @endif
                            <div class="flex-1">
                                <input 
                                    wire:model="new_foto_usaha" 
                                    type="file" 
                                    accept="image/*"
                                    class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer"
                                >
                                <p class="text-[11px] text-slate-400 mt-1">Ukuran foto maksimal 2MB. Format JPG, PNG, WEBP.</p>
                            </div>
                        </div>
                        @error('new_foto_usaha')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                        <button 
                            type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-md shadow-emerald-600/20 transition disabled:opacity-50 flex items-center gap-2 cursor-pointer"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove wire:target="save">Simpan Perubahan Profil</span>
                            <span wire:loading wire:target="save" class="flex items-center gap-2">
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
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                <h3 class="font-bold text-slate-900 text-sm mb-2">Toko di Katalog Publik</h3>
                <p class="text-xs text-slate-500 leading-relaxed mb-4">
                    Lihat bagaimana profil usaha Anda ditampilkan kepada calon pembeli di lingkungan sekitar.
                </p>
                @if($umkm->exists)
                    <a href="{{ route('catalog.umkm', $umkm->id) }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 py-2 px-4 rounded-xl border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-xs font-bold transition">
                        <span>Lihat Toko Publik</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
