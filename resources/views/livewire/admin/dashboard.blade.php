<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Dashboard Administrator</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan operasional dan statistik ekosistem PasarTetangga</p>
        </div>
        <div>
            <a href="{{ route('admin.moderation') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Periksa Antrean Moderasi ({{ $pendingProducts }})</span>
            </a>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <!-- Card 1: Pengguna -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pengguna</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalUsers }}</h3>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Akun terdaftar</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>

        <!-- Card 2: Penjual -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penjual Mitra</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalPenjual }}</h3>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Pelaku usaha</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
        </div>

        <!-- Card 3: UMKM -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Profil UMKM</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalUmkm }}</h3>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Toko aktif</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
        </div>

        <!-- Card 4: Total Produk -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Produk</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalProducts }}</h3>
                <span class="text-[11px] text-emerald-600 font-semibold mt-0.5 block">{{ $publishedProducts }} Tayang</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10l8 4" />
                </svg>
            </div>
        </div>

        <!-- Card 5: Menunggu Moderasi -->
        <div class="bg-white p-5 rounded-2xl border border-amber-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Perlu Moderasi</p>
                <h3 class="text-2xl font-black text-amber-700 mt-1">{{ $pendingProducts }}</h3>
                <span class="text-[11px] text-amber-600 mt-0.5 block">Menunggu verifikasi</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                ⚠️
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Grafik 1: Produk Berdasarkan Kategori -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center justify-between">
                <span>Distribusi Produk Berdasarkan Kategori</span>
                <span class="text-xs text-slate-400">Database Aktual</span>
            </h2>
            <div class="relative h-64">
                <canvas id="adminCategoryChart"></canvas>
            </div>
        </div>

        <!-- Grafik 2: Komposisi Status Produk -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center justify-between">
                <span>Status Moderasi Produk</span>
                <span class="text-xs text-slate-400">Database Aktual</span>
            </h2>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="adminStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">Aktivitas Produk Terbaru Masuk</h2>
            <a href="{{ route('admin.moderation') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Buka Moderasi →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="pb-3">Produk</th>
                        <th class="pb-3">UMKM Penjual</th>
                        <th class="pb-3">Kategori</th>
                        <th class="pb-3">Harga</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($recentProducts as $prod)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 font-bold text-slate-900">
                                {{ $prod->nama_produk }}
                                <div class="text-[11px] text-slate-400 font-normal">{{ $prod->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="py-3 text-xs text-slate-700">
                                {{ $prod->umkm?->nama_usaha ?? 'Tanpa UMKM' }}
                            </td>
                            <td class="py-3 text-xs text-slate-600">
                                {{ $prod->category?->nama_kategori }}
                            </td>
                            <td class="py-3 text-xs font-semibold text-slate-800">
                                {{ $prod->formatted_harga }}
                            </td>
                            <td class="py-3">
                                @if($prod->isPublished())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        Published
                                    </span>
                                @elseif($prod->isDraft())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        Menunggu
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 text-right">
                                <a href="{{ route('admin.moderation') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-800">
                                    Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                Belum ada aktivitas produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Chart Kategori
        const catCtx = document.getElementById('adminCategoryChart');
        if (catCtx) {
            new Chart(catCtx, {
                type: 'bar',
                data: {
                    labels: @json($catLabels),
                    datasets: [{
                        label: 'Jumlah Produk',
                        data: @json($catCounts),
                        backgroundColor: '#10b981',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }

        // Chart Status
        const statusCtx = document.getElementById('adminStatusChart');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($statusLabels),
                    datasets: [{
                        data: @json($statusCounts),
                        backgroundColor: [
                            '#059669', // Published
                            '#f59e0b', // Menunggu
                            '#f43f5e'  // Ditolak
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 11
                                },
                                boxWidth: 12
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
