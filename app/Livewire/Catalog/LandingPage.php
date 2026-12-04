<?php

namespace App\Livewire\Catalog;

use App\Livewire\Concerns\InteractsWithFavorites;
use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'PasarTetangga — Direktori UMKM Lokal Berbasis AI'])]
class LandingPage extends Component
{
    use InteractsWithFavorites;

    public string $search = '';

    public function submitSearch()
    {
        if (trim($this->search) !== '') {
            return $this->redirectRoute('catalog.index', ['search' => trim($this->search)], navigate: false);
        }

        return $this->redirectRoute('catalog.index', navigate: false);
    }

    public function render()
    {
        $categories = Category::withCount(['products' => fn ($q) => $q->published()])
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $featuredProducts = Product::published()
            ->with(['umkm', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $featuredUmkms = Umkm::whereHas('products', fn ($q) => $q->published())
            ->withCount(['products' => fn ($q) => $q->published()])
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'totalUmkm' => Umkm::count(),
            'totalProducts' => Product::published()->count(),
            'totalCategories' => Category::count(),
        ];

        return view('livewire.catalog.landing-page', compact(
            'categories',
            'featuredProducts',
            'featuredUmkms',
            'stats'
        ));
    }
}
