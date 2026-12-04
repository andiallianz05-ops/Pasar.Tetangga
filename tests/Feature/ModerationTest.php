<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menyetujui_produk_draft(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->draft()->create(['nama_produk' => 'Batik Tulis Madura']);

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\ProductModeration::class)
            ->call('approve', $product->id)
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertEquals('published', $product->status);
        $this->assertNull($product->rejection_reason);
    }

    public function test_admin_dapat_menolak_produk_dengan_alasan(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->draft()->create(['nama_produk' => 'Produk Foto Gelap']);

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\ProductModeration::class)
            ->call('openRejectModal', $product->id)
            ->set('rejectionReason', 'Foto produk terlalu gelap dan buram. Mohon ganti foto.')
            ->call('submitReject')
            ->assertHasNoErrors();

        $product->refresh();
        $this->assertEquals('rejected', $product->status);
        $this->assertEquals('Foto produk terlalu gelap dan buram. Mohon ganti foto.', $product->rejection_reason);
    }
}

