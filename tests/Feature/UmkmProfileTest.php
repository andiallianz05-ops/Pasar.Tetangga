<?php

namespace Tests\Feature;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UmkmProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjual_dapat_mengelola_profil_umkm(): void
    {
        $seller = User::factory()->penjual()->create();
        $umkm = Umkm::factory()->create([
            'user_id' => $seller->id,
            'nama_usaha' => 'Usaha Awal',
            'no_telepon' => '08123456789',
            'alamat' => 'Alamat Awal',
        ]);

        Livewire::actingAs($seller)
            ->test(\App\Livewire\Seller\UmkmProfile::class)
            ->set('nama_usaha', 'Toko Berkah Sejahtera')
            ->set('no_telepon', '08987654321')
            ->set('alamat', 'Jl. Pahlawan No. 45')
            ->set('deskripsi', 'Pusat oleh-oleh khas daerah kualitas nomor satu.')
            ->call('save')
            ->assertHasNoErrors();

        $umkm->refresh();
        $this->assertEquals('Toko Berkah Sejahtera', $umkm->nama_usaha);
        $this->assertEquals('08987654321', $umkm->no_telepon);
        $this->assertEquals('Jl. Pahlawan No. 45', $umkm->alamat);
    }
}

