<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_penjual_berhasil(): void
    {
        Livewire::test(\App\Livewire\Auth\Register::class)
            ->set('name', 'Budi Santoso')
            ->set('email', 'budi@example.com')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->set('nama_usaha', 'Warung Budi Enak')
            ->set('no_telepon', '08123456789')
            ->set('alamat', 'Jl. Merdeka No. 10')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('seller.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'penjual',
        ]);

        $this->assertDatabaseHas('umkms', [
            'nama_usaha' => 'Warung Budi Enak',
            'no_telepon' => '08123456789',
        ]);

        $this->assertTrue(Auth::check());
        $this->assertEquals('penjual', Auth::user()->role);
    }

    public function test_login_berhasil_dan_redirect_sesuai_role(): void
    {
        // 1. Login Penjual
        $seller = User::factory()->penjual()->create([
            'email' => 'seller@example.com',
            'password' => Hash::make('password123'),
        ]);

        Livewire::test(\App\Livewire\Auth\Login::class)
            ->set('email', 'seller@example.com')
            ->set('password', 'password123')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('seller.dashboard'));

        $this->assertAuthenticatedAs($seller);
        Auth::logout();

        // 2. Login Admin
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        Livewire::test(\App\Livewire\Auth\Login::class)
            ->set('email', 'admin@example.com')
            ->set('password', 'password123')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_logout_berhasil(): void
    {
        $user = User::factory()->penjual()->create();
        $this->actingAs($user);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_role_admin_dapat_akses_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }

    public function test_admin_tidak_dapat_diakses_oleh_penjual(): void
    {
        $seller = User::factory()->penjual()->create();

        $response = $this->actingAs($seller)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_seller_dashboard_tidak_dapat_diakses_oleh_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('seller.dashboard'));
        $response->assertStatus(403);
    }
}

