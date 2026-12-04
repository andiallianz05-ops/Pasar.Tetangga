<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_favorit_user_terdaftar_tidak_terduplikasi(): void
    {
        $user = User::factory()->penjual()->create();
        $product = Product::factory()->published()->create();

        // Favorite pertama kali -> ditambahkan
        Livewire::actingAs($user)
            ->test(\App\Livewire\Catalog\ProductIndex::class)
            ->call('toggleFavorite', $product->id);

        $this->assertEquals(1, Favorite::where('user_id', $user->id)->where('product_id', $product->id)->count());

        // Toggle kedua kali -> dihapus (toggle behavior)
        Livewire::actingAs($user)
            ->test(\App\Livewire\Catalog\ProductIndex::class)
            ->call('toggleFavorite', $product->id);

        $this->assertEquals(0, Favorite::where('user_id', $user->id)->where('product_id', $product->id)->count());
    }

    public function test_favorit_pengunjung_guest_menggunakan_session_dan_tidak_terduplikasi(): void
    {
        $product = Product::factory()->published()->create();

        // Tamu (guest) menyukai produk
        $component = Livewire::test(\App\Livewire\Catalog\ProductIndex::class)
            ->call('toggleFavorite', $product->id);

        $this->assertEquals(1, Favorite::where('product_id', $product->id)->count());

        // Tamu memanggil toggle lagi pada session yang sama
        $component->call('toggleFavorite', $product->id);
        $this->assertEquals(0, Favorite::where('product_id', $product->id)->count());
    }
}

