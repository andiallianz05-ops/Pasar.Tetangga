<?php

namespace App\Livewire\Catalog;

use App\Livewire\Concerns\InteractsWithFavorites;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ProductDetail extends Component
{
    use InteractsWithFavorites;

    public Product $product;

    public function mount(int $id)
    {
        $product = Product::with(['umkm.user', 'category'])->findOrFail($id);

        // Security check: if not published, only admin or the product owner seller may view
        if (! $product->isPublished()) {
            $user = Auth::user();
            if (! $user || (! $user->isAdmin() && $user->id !== $product->umkm?->user_id)) {
                abort(404, 'Produk belum dipublikasikan atau tidak tersedia.');
            }
        }

        $this->product = $product;
    }

    public function render()
    {
        $relatedProducts = Product::published()
            ->where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->take(4)
            ->get();

        return view('livewire.catalog.product-detail', compact('relatedProducts'))
            ->title($this->product->nama_produk . ' — PasarTetangga');
    }
}
