<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Utama
        $admin = User::firstOrCreate(
            ['email' => 'admin@pasartetangga.id'],
            [
                'name' => 'Administrator PasarTetangga',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. Kategori Produk
        $categoriesData = [
            [
                'nama_kategori' => 'Kuliner & Makanan Basah',
                'deskripsi' => 'Aneka masakan tradisional, lauk pauk, kue basah, dan katering rumahan.',
            ],
            [
                'nama_kategori' => 'Camilan & Makanan Ringan',
                'deskripsi' => 'Keripik, kue kering, kacang sangrai, dan aneka jajanan gurih.',
            ],
            [
                'nama_kategori' => 'Minuman & Kopi Lokal',
                'deskripsi' => 'Kopi seduh, jus buah lokal, jamu herbal tradisional, dan susu segar.',
            ],
            [
                'nama_kategori' => 'Kerajinan Tangan & Kriya',
                'deskripsi' => 'Anyaman bambu, keramik, hiasan dinding, dan pernak-pernik handmade.',
            ],
            [
                'nama_kategori' => 'Fashion & Kain Nusantara',
                'deskripsi' => 'Batik lokal, baju bordir kasual, tas rajut, dan hijab syari.',
            ],
            [
                'nama_kategori' => 'Pertanian & Produk Organik',
                'deskripsi' => 'Sayuran segar hidroponik, madu hutan murni, dan bibit tanaman.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['nama_kategori']] = Category::firstOrCreate(
                ['nama_kategori' => $catData['nama_kategori']],
                $catData
            );
        }

        // 3. Akun Penjual 1: Warung Kopi & Camilan Bu Budi
        $penjual1 = User::firstOrCreate(
            ['email' => 'budi@pasartetangga.id'],
            [
                'name' => 'Ibu Budiarti',
                'password' => Hash::make('password'),
                'role' => 'penjual',
            ]
        );

        $umkm1 = Umkm::firstOrCreate(
            ['user_id' => $penjual1->id],
            [
                'nama_usaha' => 'Dapur Bu Budi Nusantara',
                'deskripsi' => 'Spesialis kuliner rumahan warisan keluarga dan kue tradisional higienis tanpa pengawet.',
                'alamat' => 'Jl. Kenanga No. 14, RT 02/RW 04, Kelurahan Sukamaju',
                'no_telepon' => '081234567890',
                'foto_usaha' => null,
            ]
        );

        // 4. Akun Penjual 2: Keripik Barokah
        $penjual2 = User::firstOrCreate(
            ['email' => 'siti@pasartetangga.id'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('password'),
                'role' => 'penjual',
            ]
        );

        $umkm2 = Umkm::firstOrCreate(
            ['user_id' => $penjual2->id],
            [
                'nama_usaha' => 'Keripik Renyah Barokah',
                'deskripsi' => 'Produsen aneka keripik singkong, pisang lumer, dan tempe krispi dengan bumbu rempah asli.',
                'alamat' => 'Jl. Mawar Melati Blok C3, Kelurahan Makmur Sejahtera',
                'no_telepon' => '085712345678',
                'foto_usaha' => null,
            ]
        );

        // 5. Akun Penjual 3: Kerajinan Anyam Lestari
        $penjual3 = User::firstOrCreate(
            ['email' => 'agus@pasartetangga.id'],
            [
                'name' => 'Agus Hendra',
                'password' => Hash::make('password'),
                'role' => 'penjual',
            ]
        );

        $umkm3 = Umkm::firstOrCreate(
            ['user_id' => $penjual3->id],
            [
                'nama_usaha' => 'Bambu Anyam Lestari',
                'deskripsi' => 'Pengrajin perabot dan dekorasi rumah berbahan bambu ramah lingkungan berkualitas ekspor lokal.',
                'alamat' => 'Kampung Bambu Asri RT 01/RW 02, Desa Karanganyar',
                'no_telepon' => '082198765432',
                'foto_usaha' => null,
            ]
        );

        // 6. Produk-produk
        $productsData = [
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $categories['Kuliner & Makanan Basah']->id,
                'nama_produk' => 'Nasi Gudeg Komplit Khas Yogya',
                'deskripsi' => 'Nasi gudeg dengan nangka muda manis gurih, krecek pedas, opor ayam kampung, telur pindang, dan sambal terasi matang. Dimasak menggunakan periuk tanah liat tradisional.',
                'harga' => 28000,
                'status' => 'published',
            ],
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $categories['Kuliner & Makanan Basah']->id,
                'nama_produk' => 'Kue Lapis Legit Spesial Wijsman',
                'deskripsi' => 'Lapis legit dengan aroma butter Wijsman murni, tekstur moist, manis pas, dan dipanggang lapis demi lapis dengan penuh ketelitian.',
                'harga' => 150000,
                'status' => 'published',
            ],
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $categories['Minuman & Kopi Lokal']->id,
                'nama_produk' => 'Jamu Kunyit Asam Segar Botol 500ml',
                'deskripsi' => 'Minuman herbal dari kunyit empu pilihan dan asam jawa alami tanpa pewarna sintetis atau pemanis buatan. Menyehatkan dan menyegarkan tubuh.',
                'harga' => 15000,
                'status' => 'published',
            ],
            [
                'umkm_id' => $umkm1->id,
                'category_id' => $categories['Kuliner & Makanan Basah']->id,
                'nama_produk' => 'Ayam Bakar Madu Gurih (Porsi Keluarga)',
                'deskripsi' => 'Ayam bakar dengan marinasi rempah bawang, ketumbar, dan olesan madu hutan asli. Sudah termasuk lalapan segar dan sambal bajak pedas.',
                'harga' => 65000,
                'status' => 'draft', // Menunggu moderasi
            ],
            [
                'umkm_id' => $umkm2->id,
                'category_id' => $categories['Camilan & Makanan Ringan']->id,
                'nama_produk' => 'Keripik Pisang Cokelat Lumer 250gr',
                'deskripsi' => 'Keripik pisang kepok iris renyah diselimuti lelehan dark chocolate tebal dan taburan bubuk kakao murni. Sensasi manis legit bikin ketagihan.',
                'harga' => 22000,
                'status' => 'published',
            ],
            [
                'umkm_id' => $umkm2->id,
                'category_id' => $categories['Camilan & Makanan Ringan']->id,
                'nama_produk' => 'Keripik Singkong Pedas Daun Jeruk 300gr',
                'deskripsi' => 'Singkong pilihan bertekstur kriuk berpadu dengan cabai merah asli dan aroma harum daun jeruk purut segar. Bebas pengawet kimia.',
                'harga' => 18000,
                'status' => 'published',
            ],
            [
                'umkm_id' => $umkm2->id,
                'category_id' => $categories['Camilan & Makanan Ringan']->id,
                'nama_produk' => 'Basreng Pedas Nampol Level 5',
                'deskripsi' => 'Bakso goreng ikan tenggiri yang renyah dengan taburan bumbu cabai rawit super pedas dan gurih.',
                'harga' => 20000,
                'status' => 'rejected',
                'rejection_reason' => 'Foto produk kurang jelas dan deskripsi perlu dilengkapi dengan komposisi bahan.',
            ],
            [
                'umkm_id' => $umkm3->id,
                'category_id' => $categories['Kerajinan Tangan & Kriya']->id,
                'nama_produk' => 'Tas Anyaman Bambu Jinjing Etnik',
                'deskripsi' => 'Tas jinjing ramah lingkungan dari serat bambu tua yang diawetkan secara alami. Dilapisi pelindung anti jamur, cocok untuk belanja atau souvenir elegan.',
                'harga' => 45000,
                'status' => 'published',
            ],
            [
                'umkm_id' => $umkm3->id,
                'category_id' => $categories['Kerajinan Tangan & Kriya']->id,
                'nama_produk' => 'Tempat Tisu Anyaman Bambu Minimalis',
                'deskripsi' => 'Kotak tisu estetik dengan motif silang alami. Memberi nuansa hangat dan tropis untuk meja ruang tamu atau meja kerja.',
                'harga' => 30000,
                'status' => 'published',
            ],
            [
                'umkm_id' => $umkm3->id,
                'category_id' => $categories['Kerajinan Tangan & Kriya']->id,
                'nama_produk' => 'Lampu Meja Hias Kap Anyaman Bambu',
                'deskripsi' => 'Kap lampu meja dengan pendaran cahaya eksotis khas motif anyaman bambu pedesaan. Sudah termasuk kabel colokan dan sakelar.',
                'harga' => 85000,
                'status' => 'draft',
            ],
        ];

        foreach ($productsData as $prodData) {
            Product::firstOrCreate(
                [
                    'umkm_id' => $prodData['umkm_id'],
                    'nama_produk' => $prodData['nama_produk'],
                ],
                $prodData
            );
        }

        // 7. Seed beberapa favorit awal
        $sampleProduct = Product::where('status', 'published')->first();
        if ($sampleProduct) {
            Favorite::firstOrCreate([
                'user_id' => $penjual1->id,
                'product_id' => $sampleProduct->id,
            ]);
        }
    }
}
