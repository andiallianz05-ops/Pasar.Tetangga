<?php

namespace App\Livewire\Catalog;

use App\Livewire\Concerns\InteractsWithFavorites;
use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app', ['title' => 'Katalog Produk UMKM — PasarTetangga'])]
class ProductIndex extends Component
{
    use WithPagination;
    use InteractsWithFavorites;

    #[Url]
    public string $search = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $sort = 'latest';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function updatingSort()
    {
        $this->resetPage();
    }

    public function selectCategory(string $categoryId)
    {
        $this->category = $this->category === $categoryId ? '' : $categoryId;
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'category', 'sort']);
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::withCount(['products' => fn ($q) => $q->published()])
            ->orderBy('nama_kategori')
            ->get();

        $products = Product::published()
            ->with(['umkm', 'category'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('nama_produk', 'like', '%' . $this->search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $this->search . '%')
                        ->orWhereHas('umkm', fn ($umkm) => $umkm->where('nama_usaha', 'like', '%' . $this->search . '%'));
                });
            })
            ->when($this->category, function ($q) {
                if (is_numeric($this->category)) {
                    $q->where('category_id', $this->category);
                } else {
                    $q->whereHas('category', fn ($c) => $c->where('nama_kategori', $this->category));
                }
            })
            ->when($this->sort === 'latest', fn ($q) => $q->latest())
            ->when($this->sort === 'price_asc', fn ($q) => $q->orderBy('harga', 'asc'))
            ->when($this->sort === 'price_desc', fn ($q) => $q->orderBy('harga', 'desc'))
            ->when($this->sort === 'name_asc', fn ($q) => $q->orderBy('nama_produk', 'asc'))
            ->paginate(12);

        return view('livewire.catalog.product-index', compact('categories', 'products'));
    }
}
