<div class="bg-white py-8 px-6 shadow-xl shadow-slate-200/50 rounded-2xl border border-slate-100 sm:px-10">
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Daftar Akun Penjual</h2>
        <p class="text-sm text-slate-500 mt-1">Publikasikan produk UMKM Anda ke pasar digital secara gratis</p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <!-- Informasi Pemilik Akun -->
        <div class="border-b border-slate-100 pb-3">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">1. Data Pemilik</span>
        </div>

        <div>
            <label for="name" class="block text-xs font-semibold text-slate-700">Nama Lengkap Pemilik</label>
            <input 
                wire:model="name" 
                id="name" 
                type="text" 
                placeholder="Contoh: Budi Santoso"
                class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('name') border-rose-500 @enderror"
            >
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700">Alamat Email</label>
            <input 
                wire:model="email" 
                id="email" 
                type="email" 
                placeholder="budi@email.com"
                class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('email') border-rose-500 @enderror"
            >
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                <input 
                    wire:model="password" 
                    id="password" 
                    type="password" 
                    placeholder="Min. 8 karakter"
                    class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('password') border-rose-500 @enderror"
                >
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700">Ulangi Sandi</label>
                <input 
                    wire:model="password_confirmation" 
                    id="password_confirmation" 
                    type="password" 
                    placeholder="••••••••"
                    class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition"
                >
            </div>
        </div>

        <!-- Informasi UMKM -->
        <div class="border-b border-slate-100 pt-3 pb-2">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">2. Data Usaha / UMKM</span>
        </div>

        <div>
            <label for="nama_usaha" class="block text-xs font-semibold text-slate-700">Nama Usaha / Merk Dagang</label>
            <input 
                wire:model="nama_usaha" 
                id="nama_usaha" 
                type="text" 
                placeholder="Contoh: Dapur Kue Bu Budi"
                class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('nama_usaha') border-rose-500 @enderror"
            >
            @error('nama_usaha')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="no_telepon" class="block text-xs font-semibold text-slate-700">Nomor WhatsApp Aktif (Untuk Pemesanan)</label>
            <input 
                wire:model="no_telepon" 
                id="no_telepon" 
                type="text" 
                placeholder="08123456789"
                class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('no_telepon') border-rose-500 @enderror"
            >
            <span class="text-[11px] text-slate-500 mt-0.5 block">Format: 08xxxxxxxxxx (Calon pembeli akan menghubungi langsung ke nomor ini)</span>
            @error('no_telepon')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="alamat" class="block text-xs font-semibold text-slate-700">Alamat Tempat Usaha</label>
            <textarea 
                wire:model="alamat" 
                id="alamat" 
                rows="2" 
                placeholder="Alamat lengkap, jalan, nomor, RT/RW, kelurahan/desa"
                class="mt-1 block w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('alamat') border-rose-500 @enderror"
            ></textarea>
            @error('alamat')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-3">
            <button 
                type="submit" 
                class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-xl shadow-md shadow-emerald-600/20 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition disabled:opacity-50"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove wire:target="register">Daftar Sekarang & Buka Toko</span>
                <span wire:loading wire:target="register" class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Mendaftarkan Usaha...</span>
                </span>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
        Sudah memiliki akun? 
        <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:text-emerald-700 transition">
            Masuk di sini
        </a>
    </div>
</div>
