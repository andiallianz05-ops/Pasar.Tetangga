<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin', ['title' => 'Moderasi Produk'])]
class ProductModeration extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = 'draft'; // Default fokus pada antrean draft

    public ?int $selectedProductId = null;
    public ?Product $inspectingProduct = null;

    #[Validate('required|string|min:5', message: [
        'required' => 'Wajib memberikan alasan penolakan.',
        'min' => 'Alasan penolakan minimal 5 karakter agar jelas bagi penjual.',
    ])]
    public string $rejectionReason = '';

    public bool $showRejectModal = false;
    public bool $showInspectModal = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function inspect(int $productId)
    {
        $this->inspectingProduct = Product::with(['umkm.user', 'category'])->find($productId);
        $this->showInspectModal = true;
    }

    public function closeInspect()
    {
        $this->showInspectModal = false;
        $this->inspectingProduct = null;
    }

    public function approve(int $productId)
    {
        $product = Product::findOrFail($productId);
        $product->update([
            'status' => 'published',
            'rejection_reason' => null,
        ]);

        if ($this->inspectingProduct && $this->inspectingProduct->id === $productId) {
            $this->showInspectModal = false;
        }

        session()->flash('success', "Produk '{$product->nama_produk}' berhasil disetujui dan kini tayang di katalog publik.");
    }

    public function openRejectModal(int $productId)
    {
        $this->selectedProductId = $productId;
        $this->rejectionReason = '';
        $this->showRejectModal = true;
    }

    public function closeRejectModal()
    {
        $this->showRejectModal = false;
        $this->selectedProductId = null;
        $this->rejectionReason = '';
    }

    public function submitReject()
    {
        $this->validateOnly('rejectionReason');

        $product = Product::findOrFail($this->selectedProductId);
        $product->update([
            'status' => 'rejected',
            'rejection_reason' => $this->rejectionReason,
        ]);

        $this->closeRejectModal();
        if ($this->showInspectModal) {
            $this->showInspectModal = false;
        }

        session()->flash('success', "Produk '{$product->nama_produk}' telah ditolak dengan catatan yang dikirimkan ke penjual.");
    }

    public function render()
    {
        $products = Product::with(['umkm', 'category'])
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->search, function ($q) {
                $q->where('nama_produk', 'like', '%' . $this->search . '%')
                  ->orWhereHas('umkm', fn ($sub) => $sub->where('nama_usaha', 'like', '%' . $this->search . '%'));
            })
            ->latest()
            ->paginate(12);

        $counts = [
            'draft' => Product::draft()->count(),
            'published' => Product::published()->count(),
            'rejected' => Product::rejected()->count(),
            'all' => Product::count(),
        ];

        return view('livewire.admin.product-moderation', compact('products', 'counts'));
    }
}
