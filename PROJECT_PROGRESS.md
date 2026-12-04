# PasarTetangga — Rencana & Progres Pembangunan Proyek

Aplikasi Web: **PasarTetangga — Sistem Informasi Direktori UMKM Lokal Berbasis AI**

---

## 📋 Status Fase Pembangunan

| Fase | Deskripsi | Status |
|---|---|---|
| **FASE 1** | Analisis proyek & pemeriksaan lingkungan (Laravel 13, PHP 8.5, MySQL, Livewire, Tailwind CSS, Vite) | ✅ Selesai |
| **FASE 2** | Persiapan Database, Migration, Model, Relasi, Factory, dan Seeder | 🔄 Sedang Berjalan |
| **FASE 3** | Authentication Kustom (No Breeze), Register Penjual, Login, Logout, Role Middleware & Guards | ⏳ Menunggu |
| **FASE 4** | Layout Utama & Desain UI/UX (Landing page, Katalog publik, Detail produk, Profil UMKM, Responsive) | ⏳ Menunggu |
| **FASE 5** | Dashboard Admin & Dashboard Penjual (Statistik, Ringkasan, Sidebar, Navigasi) | ⏳ Menunggu |
| **FASE 6** | Fitur CRUD Produk, Manajemen Kategori, Manajemen Profil UMKM, Moderasi Admin, Katalog Publik, Pencarian, Filter, Favorit | ⏳ Menunggu |
| **FASE 7** | Integrasi AI Generator Deskripsi Produk (Gemini API / Fallback cerdas) & Grafik Chart.js Realtime | ⏳ Menunggu |
| **FASE 8** | Testing Komprehensif (Unit & Feature Tests), Dokumentasi Lengkap (README.md, ERD, Flowchart), Siap Deployment | ⏳ Menunggu |

---

## Catatan Teknis & Arsitektur
- **Stack**: Laravel 13, PHP 8.5, Livewire v4, Tailwind CSS v4, MySQL, Chart.js.
- **Autentikasi**: Custom Livewire + Laravel Auth built-in (Tanpa Breeze).
- **Role**: `admin` dan `penjual`. Pengunjung umum tanpa login dengan sesi favorit fleksibel.
- **AI**: Layanan mandiri di `App\Services\Ai\AiService` dengan rate limiting dan fallback cerdas jika API key belum diset.

