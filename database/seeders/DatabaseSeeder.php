<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Book;
use App\Models\Category;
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
        // 1. Akun Pengguna (Admin & Customer)
        User::updateOrCreate(
            ['email' => 'admin@bookwaz.com'],
            [
                'name'       => 'Administrator BookWaz',
                'password'   => Hash::make('Admin123!'),
                'phone'      => '081234567890',
                'NIK'        => '3171012345670001',
                'address'    => 'Jl. Thamrin No. 10, Jakarta Pusat',
                'role'       => 'admin',
                'created_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@bookwaz.com'],
            [
                'name'       => 'Pelanggan Setia BookWaz',
                'password'   => Hash::make('User123!'),
                'phone'      => '089876543210',
                'NIK'        => '3171019876540002',
                'address'    => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'role'       => 'user',
                'created_at' => now(),
            ]
        );

        // 2. Kategori Buku
        $categories = [
            [
                'id'          => 1,
                'name'        => 'Teknologi & Komputer',
                'description' => 'Buku pemrograman, software architecture, cloud, dan inovasi teknologi digital.',
                'created_at'  => now(),
            ],
            [
                'id'          => 2,
                'name'        => 'Fiksi & Sastra',
                'description' => 'Novel sastra pilihan, roman klasik, dan fiksi kontemporer karya penulis terbaik.',
                'created_at'  => now(),
            ],
            [
                'id'          => 3,
                'name'        => 'Bisnis & Ekonomi',
                'description' => 'Buku strategi investasi, manajemen keuangan bisnis, dan ekosistem startup.',
                'created_at'  => now(),
            ],
            [
                'id'          => 4,
                'name'        => 'Pengembangan Diri',
                'description' => 'Buku produktivitas, psikologi praktis, dan pembentukan mindset bertumbuh.',
                'created_at'  => now(),
            ],
            [
                'id'          => 5,
                'name'        => 'Sains & Edukasi',
                'description' => 'Buku sains populer, fisika kuantum, astronomi, dan sejarah peradaban manusia.',
                'created_at'  => now(),
            ],
            [
                'id'          => 8,
                'name'        => 'Baru',
                'description' => 'Koleksi rilis judul buku terbaru di BookWaz.',
                'created_at'  => now(),
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['id' => $cat['id']], $cat);
        }

        // 3. Banner Hero Slider
        $banners = [
            [
                'id'         => 1,
                'title'      => 'Buku Referensi Terbaik untuk Masa Depan Digital',
                'subtitle'   => 'Dari dasar pemrograman web PHP & MySQL hingga standar kode berkelas dunia Clean Code. Tersedia buku fisik original berstandar industri.',
                'badge_text' => 'Spesial Teknologi & Pemrograman',
                'btn1_label' => 'Telusuri Buku IT',
                'btn1_url'   => '?category=1#katalog',
                'btn2_label' => 'Semua Koleksi',
                'btn2_url'   => '#katalog',
                'bg_class'   => 'slide-bg-teal',
                'image'      => 'banner_6aebf0c123a60.jpg',
                'sort_order' => 1,
                'is_active'  => true,
                'created_at' => now(),
            ],
            [
                'id'         => 2,
                'title'      => 'Selami Kisah Legendaris & Perjalanan Jiwa',
                'subtitle'   => 'Nikmati novel bestseller inspiratif Bumi Manusia karya Pramoedya Ananta Toer dan Laskar Pelangi langsung dari penerbit resmi.',
                'badge_text' => 'Mahakarya Sastra Indonesia',
                'btn1_label' => 'Jelajahi Sastra',
                'btn1_url'   => '?category=2#katalog',
                'btn2_label' => 'Semua Koleksi',
                'btn2_url'   => '#katalog',
                'bg_class'   => 'slide-bg-wine',
                'image'      => 'banner_6ae991b9ecc9a.jpg',
                'sort_order' => 2,
                'is_active'  => true,
                'created_at' => now(),
            ],
            [
                'id'         => 3,
                'title'      => 'Bentuk Kebiasaan Unggul & Kebebasan Finansial',
                'subtitle'   => 'Transformasi kebiasaan positif bersama Atomic Habits dan bangun kecerdasan mengelola kekayaan lewat The Psychology of Money.',
                'badge_text' => 'Pengembangan Diri & Finansial',
                'btn1_label' => 'Pengembangan Diri',
                'btn1_url'   => '?category=4#katalog',
                'btn2_label' => 'Bisnis & Ekonomi',
                'btn2_url'   => '?category=3#katalog',
                'bg_class'   => 'slide-bg-green',
                'image'      => 'banner_6aec3f8ae1e09.jpg',
                'sort_order' => 3,
                'is_active'  => true,
                'created_at' => now(),
            ],
            [
                'id'         => 4,
                'title'      => 'Belanja Nyaman dengan Checkout Instan BookWaz',
                'subtitle'   => 'Bayar langsung terkonfirmasi lunas, packing aman dengan bubble wrap tebal tanpa biaya tambahan, dan jaminan buku original resmi.',
                'badge_text' => 'Transaksi Aman & Terpercaya',
                'btn1_label' => 'Semua Koleksi',
                'btn1_url'   => '#katalog',
                'btn2_label' => 'Hubungi Admin',
                'btn2_url'   => 'contact',
                'bg_class'   => 'slide-bg-forest',
                'image'      => null,
                'sort_order' => 4,
                'is_active'  => true,
                'created_at' => now(),
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['id' => $b['id']], $b);
        }

        // 4. Katalog Buku
        $books = [
            [
                'id'          => 21,
                'category_id' => 5,
                'title'       => 'A Brief History of Time: Sejarah Singkat Waktu',
                'author'      => 'Stephen Hawking',
                'publisher'   => 'Gramedia Pustaka Utama',
                'year'        => 2019,
                'price'       => 99000,
                'stock'       => 15,
                'cover_image' => 'book_6aec62ae36253.jpg',
                'description' => 'Buku sains populer legendaris yang menjelaskan asal mula alam semesta, lubang hitam, dan teori relativitas secara memikat.',
                'created_at'  => now(),
            ],
            [
                'id'          => 20,
                'category_id' => 5,
                'title'       => 'Cosmos: Menjelajahi Alam Semesta dan Kehidupan',
                'author'      => 'Carl Sagan',
                'publisher'   => 'Kepustakaan Populer Gramedia',
                'year'        => 2020,
                'price'       => 120000,
                'stock'       => 14,
                'cover_image' => 'book_6aec62dd230bc.jpg',
                'description' => 'Perjalanan kosmik menyelami 15 miliar tahun evolusi kosmos dan perkembangan peradaban serta ilmu pengetahuan.',
                'created_at'  => now(),
            ],
            [
                'id'          => 19,
                'category_id' => 5,
                'title'       => 'Sapiens: Riwayat Singkat Umat Manusia',
                'author'      => 'Yuval Noah Harari',
                'publisher'   => 'KPG',
                'year'        => 2021,
                'price'       => 135000,
                'stock'       => 17,
                'cover_image' => 'book_6aec6307a9364.jpeg',
                'description' => 'Menjelajahi bagaimana spesies Homo sapiens berhasil menaklukkan bumi melalui tiga revolusi besar.',
                'created_at'  => now(),
            ],
            [
                'id'          => 18,
                'category_id' => 4,
                'title'       => 'Deep Work: Aturan Sukses di Dunia Penuh Gangguan',
                'author'      => 'Cal Newport',
                'publisher'   => 'Gramedia',
                'year'        => 2020,
                'price'       => 135000,
                'stock'       => 11,
                'cover_image' => 'book_6aec6328df173.jpg',
                'description' => 'Panduan meningkatkan fokus mendalam dan kemampuan konsentrasi tanpa gangguan di era digital.',
                'created_at'  => now(),
            ],
            [
                'id'          => 17,
                'category_id' => 4,
                'title'       => 'Berani Tidak Disukai',
                'author'      => 'Ichiro Kishimi & Fumitake Koga',
                'publisher'   => 'Gramedia Pustaka Utama',
                'year'        => 2021,
                'price'       => 98000,
                'stock'       => 22,
                'cover_image' => 'book_6aec634c78c92.jpg',
                'description' => 'Filosofi Adlerian tentang keberanian menentukan masa depan sendiri dan membebaskan diri dari ekspektasi orang lain.',
                'created_at'  => now(),
            ],
            [
                'id'          => 14,
                'category_id' => 3,
                'title'       => 'Zero to One: Membangun Masa Depan Bisnis Baru',
                'author'      => 'Peter Thiel & Blake Masters',
                'publisher'   => 'Gramedia',
                'year'        => 2020,
                'price'       => 92000,
                'stock'       => 14,
                'cover_image' => 'book_6aec639fe5146.jpg',
                'description' => 'Catatan tentang bagaimana membangun perusahaan dan menciptakan sesuatu yang benar-benar baru di masa depan.',
                'created_at'  => now(),
            ],
            [
                'id'          => 13,
                'category_id' => 3,
                'title'       => 'Rich Dad Poor Dad: Pendidikan Finansial yang Sebenarnya',
                'author'      => 'Robert T. Kiyosaki',
                'publisher'   => 'Gramedia Pustaka Utama',
                'year'        => 2021,
                'price'       => 78000,
                'stock'       => 24,
                'cover_image' => 'book_6aec63c041ba6.jpg',
                'description' => 'Pendidikan finansial dan mindset keuangan tentang aset, liabilitas, serta membangun kemandirian ekonomi.',
                'created_at'  => now(),
            ],
            [
                'id'          => 12,
                'category_id' => 2,
                'title'       => 'Gadis Kretek',
                'author'      => 'Ratih Kumala',
                'publisher'   => 'Gramedia Pustaka Utama',
                'year'        => 2022,
                'price'       => 88000,
                'stock'       => 18,
                'cover_image' => 'book_6aec63dda898c.jpg',
                'description' => 'Kisah drama keluarga, cinta, dan rahasia pabrik kretek legendaris di tanah Jawa tempo dulu.',
                'created_at'  => now(),
            ],
            [
                'id'          => 10,
                'category_id' => 2,
                'title'       => 'Laut Bercerita',
                'author'      => 'Leila S. Chudori',
                'publisher'   => 'Kepustakaan Populer Gramedia',
                'year'        => 2022,
                'price'       => 110000,
                'stock'       => 20,
                'cover_image' => 'book_6aec63fa33962.jpg',
                'description' => 'Kisah para aktivis mahasiswa dan keluarga korban penghilangan paksa yang mengharukan dan penuh makna.',
                'created_at'  => now(),
            ],
            [
                'id'          => 9,
                'category_id' => 1,
                'title'       => 'Designing Data-Intensive Applications',
                'author'      => 'Martin Kleppmann',
                'publisher'   => "O'Reilly Media",
                'year'        => 2021,
                'price'       => 220000,
                'stock'       => 21,
                'cover_image' => 'book_6aec648e0ea3d.png',
                'description' => 'Panduan komprehensif arsitektur sistem data skala besar, skalabilitas, keandalan, dan konsistensi data.',
                'created_at'  => now(),
            ],
            [
                'id'          => 6,
                'category_id' => 4,
                'title'       => 'Atomic Habits: Perubahan Kecil Hasil Luar Biasa',
                'author'      => 'James Clear',
                'publisher'   => 'Gramedia Pustaka Utama',
                'year'        => 2021,
                'price'       => 108000,
                'stock'       => 21,
                'cover_image' => 'book_6aec3f6861248.jpg',
                'description' => 'Cara praktis membangun kebiasaan baik dan menghilangkan kebiasaan buruk dengan kaidah 1% perbaikan tiap hari.',
                'created_at'  => now(),
            ],
            [
                'id'          => 3,
                'category_id' => 2,
                'title'       => 'Laskar Pelangi',
                'author'      => 'Andrea Hirata',
                'publisher'   => 'Bentang Pustaka',
                'year'        => 2020,
                'price'       => 89000,
                'stock'       => 24,
                'cover_image' => 'book_6ae97c937a88c.jpg',
                'description' => 'Kisah inspiratif tentang perjuangan sepuluh anak di Belitung dalam meraih pendidikan dan impian.',
                'created_at'  => now(),
            ],
            [
                'id'          => 2,
                'category_id' => 1,
                'title'       => 'Clean Code: Panduan Menulis Kode yang Rapi',
                'author'      => 'Robert C. Martin',
                'publisher'   => 'Prentice Hall',
                'year'        => 2021,
                'price'       => 145000,
                'stock'       => 12,
                'cover_image' => 'book_6aec3f72d1c7c.jpg',
                'description' => 'Standar baku dan panduan praktis para pengembang profesional untuk menghasilkan kode yang bersih, mudah dibaca, dan modular.',
                'created_at'  => now(),
            ],
            [
                'id'          => 1,
                'category_id' => 1,
                'title'       => 'Pemrograman Web Lengkap dengan PHP & MySQL',
                'author'      => 'Didik Setiawan',
                'publisher'   => 'Informatika',
                'year'        => 2023,
                'price'       => 95000,
                'stock'       => 18,
                'cover_image' => 'book_6aec3f31b308f.webp',
                'description' => 'Panduan lengkap dan terstruktur mempelajari pengembangan web dinamis modern menggunakan PHP dan database MySQL.',
                'created_at'  => now(),
            ],
            [
                'id'          => 24,
                'category_id' => 8,
                'title'       => 'Baru',
                'author'      => 'Baru',
                'publisher'   => 'Penerbit Baru',
                'year'        => 2026,
                'price'       => 100000,
                'stock'       => 0,
                'cover_image' => null,
                'description' => 'Buku rilis judul baru di katalog BookWaz.',
                'created_at'  => now(),
            ],
            [
                'id'          => 5,
                'category_id' => 3,
                'title'       => 'The Psychology of Money',
                'author'      => 'Morgan Housel',
                'publisher'   => 'Penerbit Baca',
                'year'        => 2022,
                'price'       => 98000,
                'stock'       => 0,
                'cover_image' => 'book_6aec3f4c5541c.jpg',
                'description' => 'Pelajaran abadi mengenai kekayaan, ketamakan, dan kebahagiaan dalam mengelola finansial pribadi.',
                'created_at'  => now(),
            ],
            [
                'id'          => 4,
                'category_id' => 2,
                'title'       => 'Bumi Manusia',
                'author'      => 'Pramoedya Ananta Toer',
                'publisher'   => 'Lentera Dipantara',
                'year'        => 2021,
                'price'       => 110000,
                'stock'       => 0,
                'cover_image' => 'book_6aec3ece30404.jpg',
                'description' => 'Karya sastra agung Tetralogi Buru yang mengisahkan perjuangan Minke di era pergulatan kolonial Hindia Belanda.',
                'created_at'  => now(),
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(['id' => $book['id']], $book);
        }
    }
}
