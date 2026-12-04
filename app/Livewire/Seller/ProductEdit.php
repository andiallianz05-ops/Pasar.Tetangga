<?php

namespace App\Livewire\Seller;

use App\Models\Category;
use App\Models\Product;
use App\Services\Ai\AiService;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.seller', ['title' => 'Edit Produk'])]
class ProductEdit extends Component
{
    use WithFileUploads;

    public Product $product;

    #[Validate('required|string|max:255', message: [
        'required' => 'Nama produk wajib diisi.',
    ])]
    public string $nama_produk = '';

    #[Validate('required|exists:categories,id', message: [
        'required' => 'Pilih kategori produk.',
        'exists' => 'Kategori tidak valid.',
    ])]
    public ?int $category_id = null;

    #[Validate('required|numeric|min:500', message: [
        'required' => 'Harga wajib diisi.',
        'numeric' => 'Harga harus berupa angka.',
        'min' => 'Harga minimal Rp 500.',
    ])]
    public ?float $harga = null;

    #[Validate('required|string|min:15', message: [
        'required' => 'Deskripsi wajib diisi.',
        'min' => 'Deskripsi minimal 15 karakter.',
    ])]
    public string $deskripsi = '';

    #[Validate('nullable|image|max:2048', message: [
        'image' => 'File harus berupa gambar.',
        'max' => 'Ukuran gambar maksimal 2MB.',
    ])]
    public $new_foto_produk;

    public ?string $existingFoto = null;

    // AI Helper state
    public bool $showAiModal = false;
    public string $aiKeyFeatures = '';
    public string $aiTargetAudience = '';
    public string $aiResultDescription = '';
    public bool $isAiLoading = false;
    public string $aiMessage = '';

    public function mount(Product $product)
    {
        $this->authorize('update', $product);

        $this->product = $product;
        $this->nama_produk = $product->nama_produk;
        $this->category_id = $product->category_id;
        $this->harga = (float) $product->harga;
        $this->deskripsi = $product->deskripsi;
        $this->existingFoto = $product->foto_produk;
    }

    public function openAiModal()
    {
        $this->showAiModal = true;
        $this->aiMessage = '';
        if (empty($this->aiResultDescription)) {
            $this->aiResultDescription = $this->deskripsi;
        }
    }

    public function closeAiModal()
    {
        $this->showAiModal = false;
    }

    public function generateAiDescription(AiService $aiService)
    {
        if (empty($this->nama_produk)) {
            $this->addError('nama_produk', 'Isi nama produk terlebih dahulu.');
            return;
        }

        if (empty($this->category_id)) {
            $this->addError('category_id', 'Pilih kategori produk terlebih dahulu.');
            return;
        }

        if (empty($this->aiKeyFeatures)) {
            $this->addError('aiKeyFeatures', 'Berikan informasi fakta atau keunggulan produk.');
            return;
        }

        $category = Category::find($this->category_id);
        $categoryName = $category ? $category->nama_kategori : 'Umum';

        $this->isAiLoading = true;

        $response = $aiService->generateProductDescription(
            productName: $this->nama_produk,
            categoryName: $categoryName,
            keyFeatures: $this->aiKeyFeatures,
            targetAudience: $this->aiTargetAudience
        );

        $this->isAiLoading = false;

        if ($response['success']) {
            $this->aiResultDescription = $response['description'];
            $this->aiMessage = $response['message'];
        } else {
            $this->addError('aiError', $response['message']);
        }
    }

    public function applyAiDescription()
    {
        if (! empty($this->aiResultDescription)) {
            $this->deskripsi = $this->aiResultDescription;
            $this->showAiModal = false;
            session()->flash('success', 'Deskripsi dari AI berhasil diterapkan!');
        }
    }

    public function update()
    {
        $this->authorize('update', $this->product);
        $this->validate();

        $fotoPath = $this->existingFoto;
        if ($this->new_foto_produk) {
            if ($this->existingFoto && Storage::disk('public')->exists($this->existingFoto)) {
                Storage::disk('public')->delete($this->existingFoto);
            }
            $fotoPath = $this->new_foto_produk->store('products', 'public');
        }

        // If previously rejected, update status to draft for re-moderation
        $newStatus = $this->product->status === 'rejected' ? 'draft' : $this->product->status;

        $this->product->update([
            'category_id' => $this->category_id,
            'nama_produk' => $this->nama_produk,
            'deskripsi' => $this->deskripsi,
            'harga' => $this->harga,
            'foto_produk' => $fotoPath,
            'status' => $newStatus,
            'rejection_reason' => $this->product->status === 'rejected' ? null : $this->product->rejection_reason,
        ]);

        session()->flash('success', 'Data produk berhasil diperbarui.');
        return $this->redirectRoute('seller.products.index', navigate: false);
    }

    public function render()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('livewire.seller.product-edit', compact('categories'));
    }
}
