<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_produk_published_muncul_di_katalog_publik(): void
    {
        $published = Product::factory()->published()->create(['nama_produk' => 'Kopi Robusta Super']);

        Livewire::test(\App\Livewire\Catalog\ProductIndex::class)
            ->assertSee('Kopi Robusta Super');
    }

    public function test_produk_draft_dan_rejected_tidak_muncul_di_katalog_publik(): void
    {
        Product::factory()->draft()->create(['nama_produk' => 'Produk Masih Draft Rahasia']);
        Product::factory()->rejected()->create(['nama_produk' => 'Produk Ditolak Pelanggaran']);

        Livewire::test(\App\Livewire\Catalog\ProductIndex::class)
            ->assertDontSee('Produk Masih Draft Rahasia')
            ->assertDontSee('Produk Ditolak Pelanggaran');
    }

    public function test_pencarian_katalog_berfungsi(): void
    {
        Product::factory()->published()->create(['nama_produk' => 'Kue Lapis Legit Spesial']);
        Product::factory()->published()->create(['nama_produk' => 'Keripik Tempe Crispy']);

        Livewire::test(\App\Livewire\Catalog\ProductIndex::class)
            ->set('search', 'Lapis Legit')
            ->assertSee('Kue Lapis Legit Spesial')
            ->assertDontSee('Keripik Tempe Crispy');
    }

    public function test_filter_kategori_katalog_berfungsi(): void
    {
        $catFood = Category::factory()->create(['nama_kategori' => 'Kuliner Basah']);
        $catCraft = Category::factory()->create(['nama_kategori' => 'Kerajinan']);

        Product::factory()->published()->create([
            'category_id' => $catFood->id,
            'nama_produk' => 'Nasi Bakar Cumi',
        ]);

        Product::factory()->published()->create([
            'category_id' => $catCraft->id,
            'nama_produk' => 'Anyaman Rotan Asli',
        ]);

        Livewire::test(\App\Livewire\Catalog\ProductIndex::class)
            ->set('category', (string) $catFood->id)
            ->assertSee('Nasi Bakar Cumi')
            ->assertDontSee('Anyaman Rotan Asli');
    }
}

