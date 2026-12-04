<?php

namespace App\Livewire\Seller;

use App\Models\Category;
use App\Services\Ai\AiService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.seller', ['title' => 'Asisten AI Generator Produk'])]
class AiGenerator extends Component
{
    #[Validate('required|string|max:255', message: [
        'required' => 'Nama produk wajib diisi.',
    ])]
    public string $nama_produk = '';

    #[Validate('required', message: [
        'required' => 'Pilih kategori produk.',
    ])]
    public string $kategori = '';

    #[Validate('required|string|min:10', message: [
        'required' => 'Informasi fakta/keunggulan produk wajib diisi.',
        'min' => 'Berikan minimal 10 karakter fakta produk.',
    ])]
    public string $fakta_produk = '';

    public string $target_audiens = '';

    public string $generatedDescription = '';
    public string $statusMessage = '';
    public string $generationSource = '';
    public bool $isLoading = false;

    public function generate(AiService $aiService)
    {
        $this->validate();

        $this->isLoading = true;
        $this->statusMessage = '';

        $response = $aiService->generateProductDescription(
            productName: $this->nama_produk,
            categoryName: $this->kategori,
            keyFeatures: $this->fakta_produk,
            targetAudience: $this->target_audiens
        );

        $this->isLoading = false;

        if ($response['success']) {
            $this->generatedDescription = $response['description'];
            $this->statusMessage = $response['message'];
            $this->generationSource = $response['source'];
        } else {
            $this->addError('aiError', $response['message']);
        }
    }

    public function createProductFromThis()
    {
        session()->flash('ai_draft', [
            'nama_produk' => $this->nama_produk,
            'deskripsi' => $this->generatedDescription,
        ]);

        return $this->redirectRoute('seller.products.create', navigate: false);
    }

    public function render()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('livewire.seller.ai-generator', compact('categories'));
    }
}
