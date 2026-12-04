<?php

use App\Livewire\Admin\CategoryManagement;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\ProductModeration;
use App\Livewire\Admin\UmkmManagement;
use App\Livewire\Admin\UserManagement;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Catalog\Favorites;
use App\Livewire\Catalog\LandingPage;
use App\Livewire\Catalog\ProductDetail;
use App\Livewire\Catalog\ProductIndex;
use App\Livewire\Catalog\UmkmDetail;
use App\Livewire\Seller\AiGenerator;
use App\Livewire\Seller\Dashboard as SellerDashboard;
use App\Livewire\Seller\ProductCreate;
use App\Livewire\Seller\ProductEdit;
use App\Livewire\Seller\ProductIndex as SellerProductIndex;
use App\Livewire\Seller\UmkmProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — PasarTetangga
|--------------------------------------------------------------------------
*/

// === 1. Public Catalog & Visitor Routes ===
Route::get('/', LandingPage::class)->name('home');
Route::get('/katalog', ProductIndex::class)->name('catalog.index');
Route::get('/produk/{id}', ProductDetail::class)->name('catalog.detail');
Route::get('/toko/{id}', UmkmDetail::class)->name('catalog.umkm');
Route::get('/favorit', Favorites::class)->name('catalog.favorites');

// === 2. Authentication Routes (Custom Livewire, No Breeze) ===
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

// === 3. Admin Protected Routes (Role: admin) ===
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/moderasi', ProductModeration::class)->name('moderation');
    Route::get('/kategori', CategoryManagement::class)->name('categories');
    Route::get('/umkm', UmkmManagement::class)->name('umkms');
    Route::get('/pengguna', UserManagement::class)->name('users');
});

// === 4. Seller Protected Routes (Role: penjual) ===
Route::prefix('seller')->middleware(['auth', 'seller'])->name('seller.')->group(function () {
    Route::get('/dashboard', SellerDashboard::class)->name('dashboard');
    Route::get('/produk', SellerProductIndex::class)->name('products.index');
    Route::get('/produk/tambah', ProductCreate::class)->name('products.create');
    Route::get('/produk/{product}/edit', ProductEdit::class)->name('products.edit');
    Route::get('/profil-usaha', UmkmProfile::class)->name('profile');
    Route::get('/ai-generator', AiGenerator::class)->name('ai-generator');
});
