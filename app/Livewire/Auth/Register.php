<?php

namespace App\Livewire\Auth;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.guest', ['title' => 'Daftar Akun Penjual UMKM'])]
class Register extends Component
{
    #[Validate('required|string|max:255', message: [
        'required' => 'Nama lengkap pemilik wajib diisi.',
    ])]
    public string $name = '';

    #[Validate('required|email|max:255|unique:users,email', message: [
        'required' => 'Alamat email wajib diisi.',
        'email' => 'Format email tidak valid.',
        'unique' => 'Email ini sudah terdaftar dalam sistem.',
    ])]
    public string $email = '';

    #[Validate('required|min:8|confirmed', message: [
        'required' => 'Kata sandi wajib diisi.',
        'min' => 'Kata sandi minimal 8 karakter.',
        'confirmed' => 'Konfirmasi kata sandi tidak cocok.',
    ])]
    public string $password = '';

    public string $password_confirmation = '';

    #[Validate('required|string|max:255', message: [
        'required' => 'Nama usaha / UMKM wajib diisi.',
    ])]
    public string $nama_usaha = '';

    #[Validate('required|string|min:9|max:16', message: [
        'required' => 'Nomor WhatsApp wajib diisi.',
        'min' => 'Nomor WhatsApp minimal 9 digit.',
        'max' => 'Nomor WhatsApp maksimal 16 digit.',
    ])]
    public string $no_telepon = '';

    #[Validate('required|string|max:500', message: [
        'required' => 'Alamat usaha wajib diisi.',
    ])]
    public string $alamat = '';

    public function register()
    {
        $this->validate();

        $user = DB::transaction(function () {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => 'penjual',
            ]);

            Umkm::create([
                'user_id' => $user->id,
                'nama_usaha' => $this->nama_usaha,
                'deskripsi' => 'Selamat datang di toko ' . $this->nama_usaha . '. Kami menyediakan produk lokal berkualitas.',
                'alamat' => $this->alamat,
                'no_telepon' => $this->no_telepon,
                'foto_usaha' => null,
            ]);

            return $user;
        });

        Auth::login($user);
        session()->regenerate();
        session()->flash('success', 'Selamat, akun dan profil toko Anda berhasil didaftarkan!');

        return $this->redirectRoute('seller.dashboard', navigate: false);
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
