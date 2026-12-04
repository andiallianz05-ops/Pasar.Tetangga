<?php

namespace App\Livewire\Seller;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.seller', ['title' => 'Manajemen Produk'])]
class ProductIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $category = '';

    public ?int $productToDeleteId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function confirmDelete(int $id)
    {
        $this->productToDeleteId = $id;
    }

    public function cancelDelete()
    {
        $this->productToDeleteId = null;
    }

    public function deleteProduct()
    {
        if (! $this->productToDeleteId) {
            return;
        }

        $umkm = Auth::user()->umkm;
        if (! $umkm) {
            return;
        }

        $product = Product::where('umkm_id', $umkm->id)->findOrFail($this->productToDeleteId);
        
        $this->authorize('delete', $product);

        if ($product->foto_produk && Storage::disk('public')->exists($product->foto_produk)) {
            Storage::disk('public')->delete($product->foto_produk);
        }

        $product->delete();
        $this->productToDeleteId = null;

        session()->flash('success', 'Produk berhasil dihapus dari sistem.');
    }

    public function render()
    {
        $umkm = Auth::user()->umkm;
        $categories = Category::orderBy('nama_kategori')->get();

        $products = Product::where('umkm_id', $umkm->id)
            ->with('category')
            ->when($this->search, fn ($q) => $q->where('nama_produk', 'like', '%' . $this->search . '%'))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->category, fn ($q) => $q->where('category_id', $this->category))
            ->latest()
            ->paginate(10);

        return view('livewire.seller.product-index', compact('products', 'categories'));
    }
}
