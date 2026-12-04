<?php

namespace App\Livewire\Seller;

use App\Models\Umkm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.seller', ['title' => 'Profil Usaha UMKM'])]
class UmkmProfile extends Component
{
    use WithFileUploads;

    public Umkm $umkm;

    #[Validate('required|string|max:255', message: [
        'required' => 'Nama usaha wajib diisi.',
    ])]
    public string $nama_usaha = '';

    #[Validate('nullable|string', message: [
        'string' => 'Deskripsi usaha harus berupa teks.',
    ])]
    public string $deskripsi = '';

    #[Validate('required|string|max:500', message: [
        'required' => 'Alamat usaha wajib diisi.',
    ])]
    public string $alamat = '';

    #[Validate('required|string|min:9|max:16', message: [
        'required' => 'Nomor WhatsApp wajib diisi.',
        'min' => 'Nomor WhatsApp minimal 9 digit.',
        'max' => 'Nomor WhatsApp maksimal 16 digit.',
    ])]
    public string $no_telepon = '';

    #[Validate('nullable|image|max:2048', message: [
        'image' => 'File logo/foto harus berupa gambar.',
        'max' => 'Ukuran maksimal foto 2MB.',
    ])]
    public $new_foto_usaha;

    public ?string $existingFoto = null;

    public function mount()
    {
        $this->umkm = Auth::user()->umkm ?? new Umkm();
        $this->nama_usaha = $this->umkm->nama_usaha ?? '';
        $this->deskripsi = $this->umkm->deskripsi ?? '';
        $this->alamat = $this->umkm->alamat ?? '';
        $this->no_telepon = $this->umkm->no_telepon ?? '';
        $this->existingFoto = $this->umkm->foto_usaha ?? null;
    }

    public function save()
    {
        $this->validate();

        $fotoPath = $this->existingFoto;
        if ($this->new_foto_usaha) {
            if ($this->existingFoto && Storage::disk('public')->exists($this->existingFoto)) {
                Storage::disk('public')->delete($this->existingFoto);
            }
            $fotoPath = $this->new_foto_usaha->store('umkm', 'public');
            $this->existingFoto = $fotoPath;
            $this->new_foto_usaha = null;
        }

        $this->umkm->user_id = Auth::id();
        $this->umkm->nama_usaha = $this->nama_usaha;
        $this->umkm->deskripsi = $this->deskripsi;
        $this->umkm->alamat = $this->alamat;
        $this->umkm->no_telepon = $this->no_telepon;
        $this->umkm->foto_usaha = $fotoPath;
        $this->umkm->save();

        session()->flash('success', 'Profil UMKM Anda berhasil diperbarui!');
    }

    public function render()
    {
        return view('livewire.seller.umkm-profile');
    }
}
