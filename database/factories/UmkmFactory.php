<?php

namespace Database\Factories;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Umkm>
 */
class UmkmFactory extends Factory
{
    protected $model = Umkm::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->penjual(),
            'nama_usaha' => 'UMKM ' . fake()->company(),
            'deskripsi' => fake()->paragraph(),
            'alamat' => fake()->address(),
            'no_telepon' => '08' . fake()->numerify('##########'),
            'foto_usaha' => null,
        ];
    }
}
