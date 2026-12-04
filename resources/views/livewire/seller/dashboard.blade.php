<div>
    <!-- Welcome Header -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Dashboard Mitra UMKM</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Selamat Datang, {{ auth()->user()->name }} 👋</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Toko: <span class="font-bold text-slate-700">{{ $umkm->nama_usaha }}</span> • Kelola produk dan pantau status publikasi katalog Anda.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('seller.ai-generator') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition">
                    <svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                    </svg>
                    <span>Asisten AI Produk</span>
                </a>
                <a href="{{ route('seller.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Produk</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Produk -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Produk</p>
                <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $totalProducts }}</h3>
                <span class="text-xs text-slate-400 mt-1 block">Seluruh katalog usaha</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10l8 4" />
                </svg>
            </div>
        </div>

        <!-- Card 2: Published -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Dipublikasikan</p>
                <h3 class="text-3xl font-black text-emerald-700 mt-1">{{ $publishedCount }}</h3>
                <span class="text-xs text-emerald-600/80 mt-1 block">Aktif di katalog publik</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <!-- Card 3: Menunggu Moderasi -->
        <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Menunggu Moderasi</p>
                <h3 class="text-3xl font-black text-amber-700 mt-1">{{ $draftCount }}</h3>
                <span class="text-xs text-amber-600/80 mt-1 block">Dalam antrean admin</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <!-- Card 4: Ditolak -->
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-rose-600 uppercase tracking-wider">Perlu Perbaikan</p>
                <h3 class="text-3xl font-black text-rose-700 mt-1">{{ $rejectedCount }}</h3>
                <span class="text-xs text-rose-600/80 mt-1 block">Perlu revisi data</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Chart.js: Komposisi Status Produk Toko -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs lg:col-span-1">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center justify-between">
                <span>Grafik Status Produk</span>
                <span class="text-xs font-normal text-slate-400">Data Realtime</span>
            </h2>
            <div class="relative h-64 flex items-center justify-center">
                @if($totalProducts > 0)
                    <canvas id="sellerStatusChart"></canvas>
                @else
                    <p class="text-xs text-slate-400 text-center">Belum ada produk yang ditambahkan.<br>Tambah produk pertama Anda sekarang!</p>
                @endif
            </div>
        </div>

        <!-- Tabel Produk Terbaru -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Aktivitas Produk Terbaru</h2>
                <a href="{{ route('seller.products.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua →</a>
            </div>

            @if($recentProducts->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="pb-3">Produk</th>
                                <th class="pb-3">Kategori</th>
                                <th class="pb-3">Harga</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($recentProducts as $item)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-3">
                                        <div class="font-bold text-slate-900">{{ $item->nama_produk }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $item->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="py-3 text-xs text-slate-600">
                                        {{ $item->category?->nama_kategori ?? '-' }}
                                    </td>
                                    <td class="py-3 text-xs font-semibold text-slate-800">
                                        {{ $item->formatted_harga }}
                                    </td>
                                    <td class="py-3">
                                        @if($item->isPublished())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                                ● Published
                                            </span>
                                        @elseif($item->isDraft())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                                ● Menunggu
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800" title="{{ $item->rejection_reason }}">
                                                ● Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('seller.products.edit', $item->id) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-800">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-12 text-center text-slate-400 text-sm">
                    <svg class="mx-auto h-10 w-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    Belum ada produk yang didaftarkan.
                    <div class="mt-3">
                        <a href="{{ route('seller.products.create') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-bold bg-emerald-600 text-white rounded-lg">
                            + Tambah Produk Sekarang
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('sellerStatusChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [{
                        data: @json($chartData['data']),
                        backgroundColor: [
                            '#059669', // Emerald
                            '#f59e0b', // Amber
                            '#f43f5e'  // Rose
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
