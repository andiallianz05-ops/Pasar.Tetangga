<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin', ['title' => 'Dashboard Administrator'])]
class Dashboard extends Component
{
    public function render()
    {
        $totalUsers = User::count();
        $totalPenjual = User::where('role', 'penjual')->count();
        $totalUmkm = Umkm::count();
        $totalProducts = Product::count();
        $pendingProducts = Product::draft()->count();
        $publishedProducts = Product::published()->count();
        $rejectedProducts = Product::rejected()->count();

        // Data Grafik 1: Produk per Kategori
        $categoryData = Category::withCount('products')->get();
        $catLabels = $categoryData->pluck('nama_kategori')->toArray();
        $catCounts = $categoryData->pluck('products_count')->toArray();

        // Data Grafik 2: Komposisi Status Produk
        $statusLabels = ['Published (Aktif)', 'Menunggu Moderasi', 'Ditolak'];
        $statusCounts = [$publishedProducts, $pendingProducts, $rejectedProducts];

        // Aktivitas Terbaru: 6 Produk Terakhir
        $recentProducts = Product::with(['umkm', 'category'])
            ->latest()
            ->take(6)
            ->get();

        return view('livewire.admin.dashboard', compact(
            'totalUsers',
            'totalPenjual',
            'totalUmkm',
            'totalProducts',
            'pendingProducts',
            'publishedProducts',
            'rejectedProducts',
            'catLabels',
            'catCounts',
            'statusLabels',
            'statusCounts',
            'recentProducts'
        ));
    }
}
