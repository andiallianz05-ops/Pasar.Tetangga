<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Manajemen Kategori Produk</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola kategori untuk pengelompokan produk UMKM di katalog publik</p>
        </div>
        <div>
            <button 
                wire:click="openCreateModal" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Kategori Baru</span>
            </button>
        </div>
    </div>

    <!-- Category List Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12">#</th>
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4">Jumlah Produk</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($categories as $index => $cat)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 text-xs text-slate-400 font-bold">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $cat->nama_kategori }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 max-w-md">
                                {{ $cat->deskripsi ?: '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold">
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold">
                                    {{ $cat->products_count }} Produk
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2">
                                <button 
                                    wire:click="edit({{ $cat->id }})" 
                                    class="px-2.5 py-1 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition"
                                >
                                    Edit
                                </button>
                                <button 
                                    wire:click="delete({{ $cat->id }})" 
                                    wire:confirm="Yakin ingin menghapus kategori '{{ $cat->nama_kategori }}'?"
                                    class="px-2.5 py-1 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada kategori yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Tambah / Edit Kategori -->
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">
                        {{ $editingCategoryId ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                    </h3>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                        ✕
                    </button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    <div>
                        <label for="nama_kategori" class="block text-xs font-bold text-slate-700">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input 
                            wire:model="nama_kategori" 
                            id="nama_kategori" 
                            type="text" 
                            placeholder="Contoh: Kuliner & Makanan Basah"
                            class="mt-1 block w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 text-sm @error('nama_kategori') border-rose-500 @enderror"
                        >
                        @error('nama_kategori')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-slate-700">Deskripsi Singkat</label>
                        <textarea 
                            wire:model="deskripsi" 
                            id="deskripsi" 
                            rows="3" 
                            placeholder="Penjelasan jenis produk dalam kategori ini..."
                            class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 text-sm"
                        ></textarea>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs">
                            Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
