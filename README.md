#deskripsi product
website yang dirancang untuk memudahkan para pelaku usaha umkm untuk mempromosikan usaha mereka dan dapat membantu customer untuk mengetahui product umkm disekitar mereka
#fitur utama aplikasi

1. Authentication

Register penjual.

Login.

Logout.

Password hashing.

Validasi form.

Session management.

Proteksi route berdasarkan role.

2. Dashboard Admin

Menampilkan:

Total pengguna.

Total penjual.

Total UMKM.

Total produk.

Produk menunggu moderasi.

Grafik perkembangan produk.

Grafik kategori produk.

Aktivitas terbaru.

3. Dashboard Penjual

Menampilkan:

Total produk.

Produk dipublikasikan.

Produk menunggu moderasi.

Produk ditolak.

Statistik produk milik penjual.

Aktivitas terbaru.

4. Manajemen Profil UMKM

Data yang dapat dikelola:

Nama usaha.

Deskripsi usaha.

Alamat usaha.

Nomor WhatsApp.

Foto atau logo usaha.

5. Manajemen Produk (CRUD)

Penjual dapat:

Menambahkan produk.

Melihat produk miliknya.

Mengedit produk.

Menghapus produk.

Mengunggah foto produk.

Informasi produk:

Nama produk.

Kategori.

Deskripsi.

Harga.

Foto produk.

Status produk.

Status produk:

Draft.

Published.

Rejected.

6. Manajemen Kategori

Admin dapat:

Menambahkan kategori.

Mengedit kategori.

Menghapus kategori.

Melihat daftar kategori.

7. Moderasi Produk

Admin dapat:

Melihat produk yang menunggu pemeriksaan.

Menyetujui produk.

Menolak produk.

Memberikan alasan penolakan.

8. Katalog Produk Publik

Pengunjung dapat:

Melihat seluruh produk yang telah dipublikasikan.

Mencari produk berdasarkan nama.

Memfilter berdasarkan kategori.

Mengurutkan produk.

Melihat detail produk.

Melihat informasi penjual.

9. Kontak Penjual melalui WhatsApp

Sediakan tombol WhatsApp pada halaman detail produk.

Nomor WhatsApp harus berasal dari data profil UMKM. Buat tautan WhatsApp dengan pesan awal yang berisi nama produk.

10. AI Product Description Generator

Integrasikan AI untuk membantu penjual membuat deskripsi produk.

Alur:

Penjual memasukkan nama produk.

Penjual memilih kategori.

Penjual memberikan informasi faktual tentang produk.

Sistem mengirimkan informasi ke AI.

AI menghasilkan draf deskripsi.

Penjual memeriksa dan mengedit hasilnya.

Penjual menyimpan deskripsi jika sudah sesuai.

Ketentuan:

API key disimpan di .env.

Jangan pernah menampilkan API key di frontend.

Panggilan API dilakukan melalui backend Laravel.

Tambahkan validasi input.

Tambahkan rate limiting.

Tangani kegagalan API dengan baik.

Jangan biarkan AI mengarang fakta tentang produk.

Hasil AI harus dapat diedit oleh penjual.

11. Grafik dan Statistik

Gunakan Chart.js.

Admin:

Grafik jumlah produk berdasarkan kategori.

Grafik status produk.

Statistik jumlah UMKM.

Penjual:

Statistik produk miliknya.

Grafik produk berdasarkan status.

Semua grafik harus mengambil data aktual dari database, bukan angka dummy.

12. Favorit Produk

Sediakan fitur untuk menyimpan produk favorit.

#Teknologi yang digunakan

Backend: Laravel.

Frontend: Laravel Blade.

Interaktivitas: Livewire.

Database: MySQL.

Styling: Bootstrap 5 atau Tailwind CSS. Pilih salah satu dan gunakan secara konsisten.

Grafik: Chart.js.

AI: API dari penyedia AI yang dapat dikonfigurasi.

Version Control: Git dan GitHub.

#instalasi project

terlebih dulu sesuaikan env.

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pasar_tetangga
DB_USERNAME=root
DB_PASSWORD=root

konfigurasi AI generator

AI_PROVIDER=gemini
AI_API_KEY=isi_api_key_gemini_anda
AI_MODEL=gemini-2.5-flash

migrasi database dan seeder
php artisan migrate --seed

#untuk build aset dan menjalankan proyek

php artisan serve
npm rundev

#menjalankan proyek
membuka terminal
jika dependency belum terpasang maka jaankan perintah berikut

composer install
npm install

menjalankan database
php artisan migrate

untuk mengakses website
php artisan serve
npm run dev

































<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
