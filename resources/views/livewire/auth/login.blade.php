<div class="bg-white py-8 px-6 shadow-xl shadow-slate-200/50 rounded-2xl border border-slate-100 sm:px-10">
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Selamat Datang Kembali</h2>
        <p class="text-sm text-slate-500 mt-1">Masuk ke akun Anda untuk mengelola produk & UMKM</p>
    </div>

    <!-- Quick Credentials Helper for Demo & Evaluation -->
    <div class="mb-6 p-3 bg-emerald-50/70 border border-emerald-200/60 rounded-xl text-xs text-slate-700">
        <p class="font-bold text-emerald-800 mb-1 flex items-center gap-1">
            <span>🔑 Akun Uji Coba:</span>
        </p>
        <div class="grid grid-cols-2 gap-2 mt-2">
            <button type="button" 
                wire:click="$set('email', 'admin@pasartetangga.id'); $set('password', 'password')"
                class="px-2.5 py-1.5 bg-white rounded-lg border border-emerald-300 text-left hover:bg-emerald-100 transition shadow-2xs">
                <span class="block font-semibold text-emerald-900">Admin</span>
                <span class="text-[10px] text-slate-500">admin@pasartetangga.id</span>
            </button>
            <button type="button" 
                wire:click="$set('email', 'budi@pasartetangga.id'); $set('password', 'password')"
                class="px-2.5 py-1.5 bg-white rounded-lg border border-emerald-300 text-left hover:bg-emerald-100 transition shadow-2xs">
                <span class="block font-semibold text-emerald-900">Penjual UMKM</span>
                <span class="text-[10px] text-slate-500">budi@pasartetangga.id</span>
            </button>
        </div>
    </div>

    <form wire:submit="login" class="space-y-5">
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
            <div class="mt-1 relative">
                <input 
                    wire:model="email" 
                    id="email" 
                    type="email" 
                    autocomplete="email" 
                    placeholder="nama@email.com"
                    class="block w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('email') border-rose-500 @enderror"
                >
            </div>
            @error('email')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
            <div class="mt-1 relative">
                <input 
                    wire:model="password" 
                    id="password" 
                    type="password" 
                    autocomplete="current-password" 
                    placeholder="••••••••"
                    class="block w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm shadow-xs transition @error('password') border-rose-500 @enderror"
                >
            </div>
            @error('password')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input 
                    wire:model="remember" 
                    id="remember" 
                    type="checkbox" 
                    class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-slate-300 rounded"
                >
                <label for="remember" class="ml-2 block text-xs text-slate-600">Ingat saya di perangkat ini</label>
            </div>
        </div>

        <div>
            <button 
                type="submit" 
                class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-xl shadow-md shadow-emerald-600/20 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition disabled:opacity-50"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove wire:target="login">Masuk ke Akun</span>
                <span wire:loading wire:target="login" class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memverifikasi...</span>
                </span>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
        Belum memiliki akun penjual? 
        <a href="{{ route('register') }}" class="font-bold text-emerald-600 hover:text-emerald-700 transition">
            Daftar Gratis Sekarang
        </a>
    </div>
</div>
