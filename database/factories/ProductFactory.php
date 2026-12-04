<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'umkm_id' => Umkm::factory(),
            'category_id' => Category::factory(),
            'nama_produk' => fake()->words(3, true),
            'deskripsi' => fake()->paragraphs(2, true),
            'harga' => fake()->numberBetween(5000, 250000),
            'foto_produk' => null,
            'status' => 'published',
            'rejection_reason' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
        ]);
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => 'published',
        ]);
    }

    public function rejected(?string $reason = 'Kualitas foto kurang jelas'): static
    {
        return $this->state(fn () => [
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);
    }
}
