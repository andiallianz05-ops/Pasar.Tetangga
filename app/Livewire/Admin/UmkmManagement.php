<?php

namespace App\Livewire\Admin;

use App\Models\Umkm;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin', ['title' => 'Data UMKM & Penjual'])]
class UmkmManagement extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $umkms = Umkm::with('user')
            ->withCount('products')
            ->when($this->search, function ($q) {
                $q->where('nama_usaha', 'like', '%' . $this->search . '%')
                  ->orWhere('alamat', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', fn ($sub) => $sub->where('name', 'like', '%' . $this->search . '%'));
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.umkm-management', compact('umkms'));
    }
}
