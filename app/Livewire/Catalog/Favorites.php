<?php

namespace App\Livewire\Catalog;

use App\Livewire\Concerns\InteractsWithFavorites;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Produk Favorit Saya — PasarTetangga'])]
class Favorites extends Component
{
    use InteractsWithFavorites;

    public function removeFavorite(int $productId)
    {
        $this->toggleFavorite($productId);
        session()->flash('success', 'Produk dihapus dari daftar favorit Anda.');
    }

    public function clearAll()
    {
        if (Auth::check()) {
            Favorite::where('user_id', Auth::id())->delete();
        } else {
            Favorite::where('session_id', $this->getSessionIdentifier())->delete();
        }

        session()->flash('success', 'Seluruh produk favorit telah dikosongkan.');
    }

    public function render()
    {
        if (Auth::check()) {
            $productIds = Favorite::where('user_id', Auth::id())->pluck('product_id');
        } else {
            $productIds = Favorite::where('session_id', $this->getSessionIdentifier())->pluck('product_id');
        }

        $favorites = Product::published()
            ->whereIn('id', $productIds)
            ->with(['umkm', 'category'])
            ->latest()
            ->get();

        return view('livewire.catalog.favorites', compact('favorites'));
    }
}
