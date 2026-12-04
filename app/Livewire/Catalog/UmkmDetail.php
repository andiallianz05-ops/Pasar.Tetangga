<?php

namespace App\Livewire\Catalog;

use App\Livewire\Concerns\InteractsWithFavorites;
use App\Models\Product;
use App\Models\Umkm;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class UmkmDetail extends Component
{
    use InteractsWithFavorites;

    public Umkm $umkm;

    public function mount(int $id)
    {
        $this->umkm = Umkm::with('user')->findOrFail($id);
    }

    public function render()
    {
        $products = Product::published()
            ->where('umkm_id', $this->umkm->id)
            ->with('category')
            ->latest()
            ->get();

        return view('livewire.catalog.umkm-detail', compact('products'))
            ->title($this->umkm->nama_usaha . ' — Profil Toko UMKM');
    }
}
