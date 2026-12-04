<?php

namespace App\Livewire\Seller;

use App\Models\Category;
use App\Models\Product;
use App\Services\Ai\AiService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.seller', ['title' => 'Tambah Produk Baru'])]
class ProductCreate extends Component
{
    use WithFileUploads;

    #[Validate('required|string|max:255', message: [
        'required' => 'Nama produk wajib diisi.',
    ])]
    public string $nama_produk = '';

    #[Validate('required|exists:categories,id', message: [
        'required' => 'Pilih kategori produk.',
        'exists' => 'Kategori yang dipilih tidak valid.',
    ])]
    public ?int $category_id = null;

    #[Validate('required|numeric|min:500', message: [
        'required' => 'Harga produk wajib diisi.',
        'numeric' => 'Harga harus berupa angka nominal.',
        'min' => 'Harga minimal Rp 500.',
    ])]
    public ?float $harga = null;

    #[Validate('required|string|min:15', message: [
        'required' => 'Deskripsi produk wajib diisi.',
        'min' => 'Deskripsi minimal 15 karakter agar informatif bagi pembeli.',
    ])]
    public string $deskripsi = '';

    #[Validate('nullable|image|max:2048', message: [
        'image' => 'File harus berupa gambar (JPG, PNG, JPEG, WEBP).',
        'max' => 'Ukuran gambar maksimal 2MB.',
    ])]
    public $foto_produk;

    // AI Helper state
    public bool $showAiModal = false;
    public string $aiKeyFeatures = '';
    public string $aiTargetAudience = '';
    public string $aiResultDescription = '';
    public bool $isAiLoading = false;
    public string $aiMessage = '';

    public function mount()
    {
        if (session()->has('ai_draft')) {
            $draft = session('ai_draft');
            $this->nama_produk = $draft['nama_produk'] ?? '';
            $this->deskripsi = $draft['deskripsi'] ?? '';
        }
    }

    public function openAiModal()
    {
        $this->showAiModal = true;
        $this->aiMessage = '';
        if (empty($this->aiResultDescription) && ! empty($this->deskripsi)) {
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
            $this->addError('nama_produk', 'Isi nama produk terlebih dahulu sebelum meminta bantuan AI.');
            return;
        }

        if (empty($this->category_id)) {
            $this->addError('category_id', 'Pilih kategori produk terlebih dahulu.');
            return;
        }

        if (empty($this->aiKeyFeatures)) {
            $this->addError('aiKeyFeatures', 'Berikan informasi fakta atau keunggulan produk (misal: bahan utama, rasa, porsi).');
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
            session()->flash('success', 'Deskripsi dari AI berhasil diterapkan pada produk!');
        }
    }

    public function save()
    {
        $this->validate();

        $umkm = Auth::user()->umkm;
        if (! $umkm) {
            session()->flash('error', 'Profil UMKM belum dibuat.');
            return;
        }

        $fotoPath = null;
        if ($this->foto_produk) {
            $fotoPath = $this->foto_produk->store('products', 'public');
        }

        Product::create([
            'umkm_id' => $umkm->id,
            'category_id' => $this->category_id,
            'nama_produk' => $this->nama_produk,
            'deskripsi' => $this->deskripsi,
            'harga' => $this->harga,
            'foto_produk' => $fotoPath,
            'status' => 'draft', // Menunggu moderasi admin
        ]);

        session()->flash('success', 'Produk berhasil ditambahkan dan masuk ke antrean moderasi admin.');
        return $this->redirectRoute('seller.products.index', navigate: false);
    }

    public function render()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('livewire.seller.product-create', compact('categories'));
    }
}
