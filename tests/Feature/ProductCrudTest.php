<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjual_dapat_menambahkan_produk_dan_upload_foto(): void
    {
        Storage::fake('public');

        $user = User::factory()->penjual()->create();
        $umkm = Umkm::factory()->create(['user_id' => $user->id]);
        $category = Category::factory()->create(['nama_kategori' => 'Camilan Enak']);

        $image = UploadedFile::fake()->create('keripik.jpg', 100, 'image/jpeg');

        Livewire::actingAs($user)
            ->test(\App\Livewire\Seller\ProductCreate::class)
            ->set('nama_produk', 'Keripik Singkong Pedas')
            ->set('category_id', $category->id)
            ->set('harga', 15000)
            ->set('deskripsi', 'Keripik singkong gurih renyah dengan bumbu cabai rawit asli.')
            ->set('foto_produk', $image)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseHas('products', [
            'umkm_id' => $umkm->id,
            'category_id' => $category->id,
            'nama_produk' => 'Keripik Singkong Pedas',
            'harga' => 15000,
            'status' => 'draft', // status awal produk adalah draft (menunggu moderasi)
        ]);

        $product = Product::first();
        $this->assertNotNull($product->foto_produk);
        Storage::disk('public')->assertExists($product->foto_produk);
    }

    public function test_penjual_dapat_mengedit_produk_miliknya(): void
    {
        $user = User::factory()->penjual()->create();
        $umkm = Umkm::factory()->create(['user_id' => $user->id]);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'umkm_id' => $umkm->id,
            'category_id' => $category->id,
            'nama_produk' => 'Nama Lama',
            'harga' => 10000,
            'status' => 'rejected',
            'rejection_reason' => 'Foto buram',
        ]);

        Livewire::actingAs($user)
            ->test(\App\Livewire\Seller\ProductEdit::class, ['product' => $product])
            ->set('nama_produk', 'Nama Baru yang Lebih Bagus')
            ->set('harga', 12500)
            ->call('update')
            ->assertHasNoErrors()
            ->assertRedirect(route('seller.products.index'));

        $product->refresh();
        $this->assertEquals('Nama Baru yang Lebih Bagus', $product->nama_produk);
        $this->assertEquals('12500.00', $product->harga);
        $this->assertEquals('draft', $product->status); // Otomatis kembali draft agar admin memeriksa ulang
    }

    public function test_penjual_dapat_menghapus_produk_miliknya(): void
    {
        $user = User::factory()->penjual()->create();
        $umkm = Umkm::factory()->create(['user_id' => $user->id]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id]);

        Livewire::actingAs($user)
            ->test(\App\Livewire\Seller\ProductIndex::class)
            ->call('confirmDelete', $product->id)
            ->call('deleteProduct')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_penjual_tidak_dapat_mengakses_atau_mengedit_produk_penjual_lain(): void
    {
        $sellerA = User::factory()->penjual()->create();
        $umkmA = Umkm::factory()->create(['user_id' => $sellerA->id]);
        $productA = Product::factory()->create(['umkm_id' => $umkmA->id]);

        $sellerB = User::factory()->penjual()->create();
        $umkmB = Umkm::factory()->create(['user_id' => $sellerB->id]);

        // Seller B trying to access Seller A's edit page
        $response = $this->actingAs($sellerB)->get(route('seller.products.edit', $productA->id));
        $response->assertStatus(403);
    }
}
