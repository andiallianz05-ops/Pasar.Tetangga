<?php

namespace App\Livewire\Seller;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.seller', ['title' => 'Dashboard Penjual'])]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $umkm = $user->umkm;

        if (! $umkm) {
            return view('livewire.seller.no-umkm');
        }

        $totalProducts = Product::where('umkm_id', $umkm->id)->count();
        $publishedCount = Product::where('umkm_id', $umkm->id)->published()->count();
        $draftCount = Product::where('umkm_id', $umkm->id)->draft()->count();
        $rejectedCount = Product::where('umkm_id', $umkm->id)->rejected()->count();

        $recentProducts = Product::where('umkm_id', $umkm->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        $chartData = [
            'labels' => ['Published', 'Menunggu Moderasi', 'Ditolak'],
            'data' => [$publishedCount, $draftCount, $rejectedCount],
        ];

        return view('livewire.seller.dashboard', compact(
            'umkm',
            'totalProducts',
            'publishedCount',
            'draftCount',
            'rejectedCount',
            'recentProducts',
            'chartData'
        ));
    }
}
