<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Message;
use App\Models\Addon;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data contoh untuk demo Explore EastJava:
 * kategori + ±50 destinasi WISATA ALAM Jawa Timur (Bromo, Ijen, Semeru, Malang, Pacitan, Madura, dll),
 * penginapan, paket wisata, add-on, akun admin & wisatawan, serta riwayat pesanan ±6 bulan
 * (untuk grafik & laporan). Pesanan, akun, dan ulasan adalah DATA CONTOH untuk demo.
 *
 * Catatan: harga adalah ESTIMASI hasil riset situs travel (2025–2026), bukan harga resmi.
 */
class DatabaseSeeder extends Seeder
{
    /** @var array<string, Destination> nama destinasi => model */
    private array $dest = [];

    public function run(): void
    {
        mt_srand(2026); // supaya data acak selalu sama setiap kali seed

        $this->seedDestinations();
        $acc = $this->seedAccommodations();
        $packages = $this->seedPackages($acc);
        $addons = $this->seedAddons();
        $admin = $this->seedUsersAndOrders($packages, $addons);
        $this->call(MitraSeeder::class);
        $this->seedArticles($admin);
        $this->seedGallery();
        $this->seedMessages();

        // Varian WebP untuk HP/layar besar (dilewati saat test: GD lambat untuk ratusan foto).
        if (! app()->runningUnitTests()) {
            $this->command?->call('foto:varian');
        }
    }

    // ================= Kategori & destinasi =================
    private function seedDestinations(): void
    {
        $data = require database_path('data/destinations.php');
        $credits = json_decode((string) @file_get_contents(database_path('data/photo-credits.json')), true) ?: [];

        $descriptions = [
            'Gunung & Kawah' => 'Gunung api, kawah, dan titik sunrise: Bromo, Ijen, Raung.',
            'Danau & Telaga' => 'Danau pegunungan yang sejuk, dari Ranu Kumbolo sampai Sarangan.',
            'Air Terjun' => 'Air terjun di lereng Semeru, Arjuno, Wilis, dan Ijen.',
            'Pantai' => 'Pantai selatan berkarang, teluk tersembunyi, dan ombak selancar.',
            'Pulau & Snorkeling' => 'Pulau kecil dan spot snorkeling di Madura, Probolinggo, dan Banyuwangi.',
            'Savana & Taman Nasional' => 'Savana, hutan, dan kawasan konservasi satwa.',
            'Goa' => 'Goa kapur di pegunungan karst Pacitan.',
        ];

        Storage::disk('public')->deleteDirectory('destinasi');
        Storage::disk('public')->makeDirectory('destinasi');

        foreach ($data as $row) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($row['category'])],
                ['name' => $row['category'], 'description' => $descriptions[$row['category']] ?? null],
            );

            $slug = Str::slug($row['name']);
            $photo = null;
            $source = database_path("data/photos/{$slug}.jpg");
            if (is_file($source)) {
                $photo = "destinasi/{$slug}.jpg";
                Storage::disk('public')->put($photo, file_get_contents($source));
            }
            $credit = $credits[$slug] ?? null;

            $this->dest[$row['name']] = Destination::create([
                'category_id' => $category->id,
                'name' => $row['name'],
                'slug' => $slug,
                'kecamatan' => $row['kecamatan'],
                'kabupaten' => $row['kabupaten'],
                'description' => $row['description'],
                'ticket_price' => $row['ticket'],
                'opening_hours' => $row['hours'],
                'latitude' => $row['lat'],
                'longitude' => $row['lng'],
                'photo' => $photo,
                'photo_credit' => $credit ? "{$credit['author']} ({$credit['license']}) via Wikimedia Commons" : null,
                'photo_source' => $credit['source'] ?? null,
                'is_hidden_gem' => $row['hidden'],
                'is_addon' => false,
                'is_active' => true,
            ]);
        }
    }

    // ================= Penginapan =================
    /**
     * Nama penginapan sengaja generik (bukan nama hotel asli) supaya tidak terkesan
     * bermitra resmi dengan hotel tertentu. Harga = estimasi pasar per malam.
     *
     * @return array<string, Accommodation>
     */
    private function seedAccommodations(): array
    {
        $rows = [
            ['Penginapan Cemoro Lawang', 'hotel', 2, 'Sukapura', 'Probolinggo', 550000, 'Air panas, Restoran, Pemandangan kaldera', 'Penginapan di bibir kaldera Bromo, 10 menit ke titik jip menuju Penanjakan.'],
            ['Homestay Ranu Pani', 'homestay', null, 'Senduro', 'Lumajang', 200000, 'Selimut tebal, Air panas, Sarapan', 'Rumah warga Desa Ranu Pani, basecamp pendakian Semeru ke Ranu Kumbolo.'],
            ['Villa Kota Batu', 'villa', null, 'Batu', 'Batu', 650000, 'Dapur, Air panas, Wi-Fi, Parkir', 'Villa sejuk di Batu untuk rombongan, dekat Coban Rondo dan jalur ke pantai Malang selatan.'],
            ['Homestay Pronojiwo', 'homestay', null, 'Pronojiwo', 'Lumajang', 225000, 'Sarapan, Air panas, Parkir', 'Homestay dekat pintu masuk Tumpak Sewu, praktis untuk turun ke dasar air terjun pagi hari.'],
            ['Penginapan Sarangan', 'hotel', 2, 'Plaosan', 'Magetan', 375000, 'Air panas, Restoran, Pemandangan telaga', 'Penginapan di tepi Telaga Sarangan, kaki Gunung Lawu.'],
            ['Homestay Pantai Pacitan', 'homestay', null, 'Donorojo', 'Pacitan', 250000, 'Sarapan, Kipas angin, Parkir', 'Homestay di jalur pantai selatan Pacitan, dekat Klayar, Srau, dan Gua Tabuhan.'],
            ['Penginapan Kota Sumenep', 'hotel', 2, 'Kota Sumenep', 'Sumenep', 325000, 'AC, Sarapan, Wi-Fi', 'Penginapan di kota Sumenep sebelum menyeberang ke Gili Labak.'],
            ['Homestay Kaki Ijen', 'homestay', null, 'Licin', 'Banyuwangi', 225000, 'Sarapan, Air panas, Parkir', 'Homestay di lereng Ijen, ±30 menit ke Paltuding (pos pendakian).'],
            ['Hotel Kota Banyuwangi', 'hotel', 3, 'Banyuwangi', 'Banyuwangi', 400000, 'Kolam renang, Restoran, AC, Wi-Fi', 'Hotel di pusat kota Banyuwangi, titik jemput open trip Ijen.'],
            ['Homestay Pulau Merah', 'homestay', null, 'Pesanggaran', 'Banyuwangi', 250000, 'Sarapan, Kipas angin, Dekat pantai', 'Homestay sederhana beberapa menit jalan kaki ke Pantai Pulau Merah.'],
            ['Surf Camp Plengkung', 'surf camp', null, 'Tegaldlimo', 'Banyuwangi', 1100000, 'Makan 3x, Listrik genset, Sewa papan', 'Kamp selancar di dalam TN Alas Purwo, menghadap ombak Plengkung (G-Land).'],
            ['Wisma Sukamade', 'guesthouse', null, 'Pesanggaran', 'Banyuwangi', 300000, 'Makan, Kipas angin, Pemandu ranger', 'Penginapan sederhana dekat pantai pendaratan penyu Sukamade (TN Meru Betiri).'],
            ['Guesthouse Situbondo', 'guesthouse', null, 'Bungatan', 'Situbondo', 300000, 'AC, Sarapan, Dekat pantai', 'Guesthouse dekat Pantai Pasir Putih, transit antara Baluran dan Bromo.'],
        ];

        // Foto penginapan = foto destinasi terdekat (bukan foto bangunan), disebut jelas di deskripsi.
        $nearby = [
            'Penginapan Cemoro Lawang' => 'Gunung Bromo & Lautan Pasir', 'Homestay Ranu Pani' => 'Ranu Pani',
            'Villa Kota Batu' => 'Coban Rondo', 'Homestay Pronojiwo' => 'Air Terjun Kapas Biru',
            'Penginapan Sarangan' => 'Telaga Sarangan', 'Homestay Pantai Pacitan' => 'Pantai Srau',
            'Penginapan Kota Sumenep' => 'Pantai Lombang', 'Homestay Kaki Ijen' => 'Kawah Ijen',
            'Hotel Kota Banyuwangi' => 'Pantai Watu Dodol', 'Homestay Pulau Merah' => 'Pantai Pulau Merah',
            'Surf Camp Plengkung' => 'Pantai Plengkung (G-Land)', 'Wisma Sukamade' => 'Pantai Sukamade (Konservasi Penyu)',
            'Guesthouse Situbondo' => 'Pantai Pasir Putih Situbondo',
        ];
        Storage::disk('public')->deleteDirectory('penginapan');

        $result = [];
        foreach ($rows as [$name, $type, $stars, $kec, $kab, $price, $fac, $desc]) {
            $slug = Str::slug($name);
            $photo = null;
            $near = $this->dest[$nearby[$name] ?? ''] ?? null;
            if ($near?->photo) {
                $photo = "penginapan/{$slug}.jpg";
                Storage::disk('public')->copy($near->photo, $photo);
                $desc .= " (Foto: suasana {$near->name} di dekat penginapan, bukan foto bangunannya.)";
            }

            $result[$name] = Accommodation::create([
                'name' => $name, 'slug' => $slug, 'type' => $type, 'stars' => $stars,
                'kecamatan' => $kec, 'kabupaten' => $kab, 'photo' => $photo,
                'price_per_night' => $price, 'facilities' => $fac, 'description' => $desc, 'is_active' => true,
            ]);
        }

        return $result;
    }

    // ================= Paket wisata =================
    /** @return array<int, Package> */
    private function seedPackages(array $acc): array
    {
        $umum = "Transport AC selama tur\nDriver + BBM + parkir\nTiket masuk semua destinasi\nAir mineral";
        $pemandu = "\nPemandu lokal";
        $jip = "\nJip 4x4 kawasan Bromo";

        $paket = [
            // ---------- Bromo ----------
            [
                'name' => 'Bromo Sunrise dari Malang', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 375000, 'featured' => true,
                'summary' => 'Midnight trip: sunrise Penanjakan, kawah Bromo, Pasir Berbisik, dan Bukit Teletubbies.',
                'description' => 'Dijemput tengah malam di Malang/Batu, pindah ke jip 4x4 di Tumpang, lalu mengejar sunrise di Penanjakan. Setelah itu turun ke lautan pasir, naik ke bibir kawah Bromo, dan berkeliling savana Bukit Teletubbies.',
                'includes' => $umum.$jip."\nTiket kawasan TN Bromo Tengger Semeru",
                'excludes' => "Sewa kuda di lautan pasir\nMakan\nTip driver",
                'meeting' => 'Hotel/stasiun di Malang atau Batu',
                'dest' => [1 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir', 'Pasir Berbisik', 'Bukit Teletubbies Bromo']],
                'it' => [[1, 'Sunrise Bromo', ['00.30 Penjemputan di Malang/Batu', '02.30 Ganti jip di Tumpang', '04.30 Sunrise Penanjakan', '07.00 Kawah Bromo', 'Pasir Berbisik & Bukit Teletubbies', '12.00 Kembali ke Malang']]],
            ],
            [
                'name' => 'Bromo & Madakaripura 2D1N dari Surabaya', 'acc' => 'Penginapan Cemoro Lawang', 'days' => 2, 'nights' => 1, 'price' => 1100000, 'featured' => false,
                'summary' => 'Menginap di bibir kaldera, sunrise Bromo, lalu air terjun tirai Madakaripura.',
                'description' => 'Lebih santai daripada midnight trip: tiba sore di Cemoro Lawang dan tidur cukup, sunrise Bromo keesokan paginya, lalu mampir Air Terjun Madakaripura sebelum diantar kembali ke Surabaya.',
                'includes' => $umum.$jip.$pemandu."\n1 malam penginapan Cemoro Lawang\nSarapan",
                'excludes' => "Ojek Madakaripura\nMakan siang & malam",
                'meeting' => 'Bandara Juanda / Stasiun Surabaya Gubeng',
                'dest' => [1 => ['Air Terjun Madakaripura'], 2 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir', 'Bukit Teletubbies Bromo']],
                'it' => [[1, 'Surabaya – Bromo', ['Penjemputan di Surabaya', 'Air Terjun Madakaripura', 'Check-in Cemoro Lawang']], [2, 'Sunrise Bromo', ['03.30 Jip ke Penanjakan', 'Kawah Bromo', 'Bukit Teletubbies', 'Antar ke Surabaya']]],
            ],

            // ---------- Ijen (slug dipertahankan: punya foto sampul khusus) ----------
            [
                'name' => 'Ijen Blue Fire Midnight Trip', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 325000, 'featured' => true,
                'summary' => 'Berangkat tengah malam, lihat api biru dan sunrise di kawah Ijen.',
                'description' => 'Dijemput dari hotel di kota Banyuwangi sekitar pukul 00.00, mendaki ±3 km dari Paltuding, menyaksikan api biru (blue fire) di dasar kawah, lalu menikmati sunrise dan danau kawah berwarna toska.',
                'includes' => $umum.$pemandu."\nMasker gas\nSenter kepala",
                'excludes' => "Ojek/troli Ijen (opsional)\nMakan\nTip pemandu",
                'meeting' => 'Hotel di kota Banyuwangi',
                'dest' => [1 => ['Kawah Ijen']],
                'it' => [[1, 'Blue Fire & Sunrise Ijen', ['00.00 Penjemputan di hotel', '01.30 Tiba di Paltuding, mulai pendakian', '03.30 Blue fire (jika jalur ke dasar kawah dibuka)', '05.30 Sunrise di bibir kawah', '09.00 Kembali ke hotel']]],
            ],
            [
                'name' => 'Ijen, Kawah Wurung & Baluran 2D1N', 'acc' => 'Homestay Kaki Ijen', 'days' => 2, 'nights' => 1, 'price' => 1150000, 'featured' => true,
                'summary' => 'Bukit savana Kawah Wurung, blue fire Ijen, lalu safari savana Baluran.',
                'description' => 'Tiga lanskap berbeda dalam dua hari: savana hijau Kawah Wurung di Bondowoso, kawah Ijen saat dini hari, dan Savana Bekol di Taman Nasional Baluran.',
                'includes' => $umum.$pemandu."\n1 malam homestay\nSarapan\nMasker gas & senter",
                'excludes' => "Makan siang & malam\nOjek Ijen",
                'meeting' => 'Kota Banyuwangi / Stasiun Ketapang',
                'dest' => [1 => ['Kawah Wurung'], 2 => ['Kawah Ijen', 'Taman Nasional Baluran (Savana Bekol)', 'Pantai Bama']],
                'it' => [[1, 'Savana Kawah Wurung', ['Penjemputan siang', 'Sore di Kawah Wurung', 'Istirahat di homestay']], [2, 'Ijen & Baluran', ['00.30 Ke Paltuding', 'Blue fire & sunrise', 'Siang ke Baluran', 'Pantai Bama', 'Pengantaran']]],
            ],

            // ---------- Overland ----------
            [
                'name' => 'Overland Bromo–Ijen 3D2N', 'acc' => 'Penginapan Cemoro Lawang', 'days' => 3, 'nights' => 2, 'price' => 1750000, 'featured' => true,
                'summary' => 'Rute klasik Jawa Timur: jemput di Surabaya, sunrise Bromo, blue fire Ijen, selesai di Ketapang.',
                'description' => 'Rute satu arah paling populer: dari Surabaya ke Bromo, menginap di bibir kaldera, sunrise Penanjakan, lalu perjalanan ke Banyuwangi untuk mendaki Ijen. Selesai di Pelabuhan Ketapang, siap menyeberang ke Bali.',
                'includes' => $umum.$jip.$pemandu."\n1 malam Cemoro Lawang + 1 malam Banyuwangi\nSarapan\nMasker gas Ijen",
                'excludes' => "Tiket pesawat/kereta\nMakan siang & malam\nTiket ferry ke Bali",
                'meeting' => 'Bandara Juanda / Stasiun Surabaya Gubeng',
                'dest' => [1 => ['Air Terjun Madakaripura'], 2 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir', 'Pasir Berbisik'], 3 => ['Kawah Ijen']],
                'it' => [[1, 'Surabaya – Bromo', ['Penjemputan Surabaya', 'Air Terjun Madakaripura', 'Check-in Cemoro Lawang']], [2, 'Bromo – Banyuwangi', ['03.30 Jip ke Penanjakan', 'Kawah Bromo & Pasir Berbisik', 'Perjalanan ±6 jam ke Banyuwangi']], [3, 'Ijen – Ketapang', ['00.30 Ke Paltuding', 'Blue fire & sunrise', 'Antar ke Pelabuhan Ketapang']]],
            ],
            [
                'name' => 'Tumpak Sewu–Bromo–Ijen 4D3N', 'acc' => 'Homestay Pronojiwo', 'days' => 4, 'nights' => 3, 'price' => 2400000, 'featured' => true,
                'summary' => 'Tiga ikon dalam satu perjalanan: air terjun Tumpak Sewu, sunrise Bromo, dan kawah Ijen.',
                'description' => 'Untuk yang ingin melihat sisi terbaik Jawa Timur sekaligus. Mulai dari Malang ke Tumpak Sewu dan Goa Tetes, lanjut ke Bromo, lalu ditutup blue fire Ijen.',
                'includes' => $umum.$jip.$pemandu."\n3 malam penginapan\nSarapan\nMasker gas Ijen",
                'excludes' => "Tiket pesawat/kereta\nMakan siang & malam\nPorter",
                'meeting' => 'Malang (stasiun/bandara/hotel)',
                'dest' => [1 => ['Air Terjun Tumpak Sewu', 'Goa Tetes'], 2 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir', 'Bukit Teletubbies Bromo'], 3 => ['Pantai Pasir Putih Situbondo'], 4 => ['Kawah Ijen']],
                'it' => [[1, 'Tumpak Sewu', ['Penjemputan di Malang', 'Turun ke dasar Tumpak Sewu', 'Goa Tetes', 'Menginap di Pronojiwo']], [2, 'Bromo', ['Sunrise Penanjakan', 'Kawah Bromo & Bukit Teletubbies', 'Menginap Cemoro Lawang']], [3, 'Menuju Timur', ['Perjalanan via pantai utara', 'Mampir Pasir Putih Situbondo', 'Menginap di Banyuwangi']], [4, 'Ijen', ['Blue fire & sunrise', 'Pengantaran']]],
            ],

            // ---------- Lumajang & Semeru ----------
            [
                'name' => 'Tumpak Sewu, Goa Tetes & Kapas Biru', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 450000, 'featured' => false,
                'summary' => 'Sehari trekking air terjun di Lumajang, latar Gunung Semeru.',
                'description' => 'Trekking ke dasar Tumpak Sewu (jalur curam dengan tangga dan tali), lanjut ke Goa Tetes, lalu air terjun Kapas Biru di Pronojiwo. Cocok untuk yang fisiknya cukup fit.',
                'includes' => $umum.$pemandu."\nMakan siang",
                'excludes' => "Pengeluaran pribadi",
                'meeting' => 'Malang (hotel/stasiun)',
                'dest' => [1 => ['Air Terjun Tumpak Sewu', 'Goa Tetes', 'Air Terjun Kapas Biru']],
                'it' => [[1, 'Air Terjun Lumajang', ['05.00 Penjemputan di Malang', 'Tumpak Sewu', 'Goa Tetes', 'Makan siang', 'Kapas Biru', 'Kembali malam hari']]],
            ],
            [
                'name' => 'Trekking Ranu Kumbolo 2D1N', 'acc' => null, 'days' => 2, 'nights' => 1, 'price' => 1550000, 'featured' => false,
                'summary' => 'Berkemah di danau Ranu Kumbolo lewat jalur pendakian Semeru dari Ranu Pani.',
                'description' => 'Pendakian ±10 km dari Ranu Pani ke Ranu Kumbolo, berkemah semalam di tepi danau, lalu sunrise dan kembali. Pendakian mengikuti kuota dan aturan TN Bromo Tengger Semeru, bisa ditutup saat cuaca buruk atau status Semeru naik.',
                'includes' => $umum.$pemandu."\nTenda, matras, sleeping bag\nMakan 3x\nSIMAKSI (izin pendakian)",
                'excludes' => "Porter pribadi\nSurat keterangan sehat",
                'meeting' => 'Malang (Stasiun Malang)',
                'dest' => [1 => ['Ranu Pani', 'Ranu Kumbolo']],
                'it' => [[1, 'Ranu Pani – Ranu Kumbolo', ['Pagi berangkat dari Malang ke Ranu Pani', 'Briefing & cek perlengkapan', 'Pendakian ±5 jam', 'Berkemah di Ranu Kumbolo']], [2, 'Sunrise & Turun', ['Sunrise di danau', 'Tanjakan Cinta (foto saja)', 'Turun ke Ranu Pani', 'Kembali ke Malang']]],
            ],

            // ---------- Malang ----------
            [
                'name' => 'Coban Rondo & Coban Pelangi', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 325000, 'featured' => false,
                'summary' => 'Dua air terjun favorit Malang dalam sehari, jalur ringan untuk keluarga.',
                'description' => 'Coban Rondo di Batu dengan jalur pendek beraspal, lalu Coban Pelangi di jalur menuju Bromo yang sering memunculkan pelangi di siang hari.',
                'includes' => $umum."\nMakan siang",
                'excludes' => "Wahana tambahan",
                'meeting' => 'Hotel di Malang/Batu',
                'dest' => [1 => ['Coban Rondo', 'Coban Pelangi']],
                'it' => [[1, 'Air Terjun Malang', ['08.00 Penjemputan', 'Coban Rondo', 'Makan siang', 'Coban Pelangi', '16.00 Kembali']]],
            ],
            [
                'name' => 'Pantai Malang Selatan', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 375000, 'featured' => false,
                'summary' => 'Snorkeling Tiga Warna, pasir putih Goa Cina, dan pura di atas karang Balekambang.',
                'description' => 'Menyusuri pesisir selatan Kabupaten Malang. Pantai Tiga Warna adalah kawasan konservasi dengan kuota dan wajib pemandu, jadi kunjungan diatur sesuai jadwal pengelola.',
                'includes' => $umum.$pemandu."\nAlat snorkeling Tiga Warna\nMakan siang",
                'excludes' => "Pengeluaran pribadi",
                'meeting' => 'Hotel di Malang',
                'dest' => [1 => ['Pantai Tiga Warna', 'Pantai Goa Cina', 'Pantai Balekambang']],
                'it' => [[1, 'Pesisir Selatan', ['06.00 Penjemputan', 'Snorkeling Tiga Warna', 'Makan siang', 'Pantai Goa Cina', 'Sore di Balekambang']]],
            ],

            // ---------- Barat & Madura ----------
            [
                'name' => 'Pacitan Pantai & Gua 2D1N', 'acc' => 'Homestay Pantai Pacitan', 'days' => 2, 'nights' => 1, 'price' => 900000, 'featured' => false,
                'summary' => 'Batu karang Klayar, pantai Srau, dan gua kapur Tabuhan.',
                'description' => 'Pacitan, ujung barat daya Jawa Timur: pantai berkarang besar di Klayar, tiga teluk kecil di Srau, dan Gua Tabuhan yang stalaktitnya bisa berbunyi.',
                'includes' => $umum.$pemandu."\n1 malam homestay\nSarapan",
                'excludes' => "Makan siang & malam\nPengeluaran pribadi",
                'meeting' => 'Solo / Madiun / Pacitan',
                'dest' => [1 => ['Gua Tabuhan', 'Pantai Klayar'], 2 => ['Pantai Srau']],
                'it' => [[1, 'Gua & Klayar', ['Penjemputan', 'Gua Tabuhan', 'Sunset Klayar']], [2, 'Srau', ['Pagi di Pantai Srau', 'Pengantaran']]],
            ],
            [
                'name' => 'Telaga Sarangan, Ngebel & Sedudo 2D1N', 'acc' => 'Penginapan Sarangan', 'days' => 2, 'nights' => 1, 'price' => 900000, 'featured' => false,
                'summary' => 'Dua telaga pegunungan dan air terjun Sedudo di sisi barat Jawa Timur.',
                'description' => 'Rute sejuk untuk yang ingin santai: Telaga Ngebel di Ponorogo, menginap di tepi Telaga Sarangan, lalu Air Terjun Sedudo di lereng Wilis.',
                'includes' => $umum."\n1 malam penginapan tepi telaga\nSarapan",
                'excludes' => "Speedboat Sarangan\nMakan siang & malam",
                'meeting' => 'Madiun / Surabaya',
                'dest' => [1 => ['Telaga Ngebel', 'Telaga Sarangan'], 2 => ['Air Terjun Sedudo']],
                'it' => [[1, 'Dua Telaga', ['Penjemputan', 'Telaga Ngebel', 'Check-in Sarangan', 'Sore keliling telaga']], [2, 'Sedudo', ['Ke Nganjuk', 'Air Terjun Sedudo', 'Pengantaran']]],
            ],
            [
                'name' => 'Gili Labak & Pantai Lombang 2D1N', 'acc' => 'Penginapan Kota Sumenep', 'days' => 2, 'nights' => 1, 'price' => 850000, 'featured' => false,
                'summary' => 'Pulau kecil berair jernih di Sumenep dan pantai cemara udang Lombang.',
                'description' => 'Menyeberang Suramadu ke ujung timur Madura. Hari pertama Pantai Lombang yang dipagari cemara udang, hari kedua perahu ke Gili Labak untuk snorkeling.',
                'includes' => $umum."\n1 malam penginapan\nPerahu PP Gili Labak\nAlat snorkeling\nSarapan",
                'excludes' => "Makan siang & malam",
                'meeting' => 'Surabaya',
                'dest' => [1 => ['Pantai Lombang'], 2 => ['Gili Labak']],
                'it' => [[1, 'Surabaya – Sumenep', ['Penjemputan Surabaya', 'Via Suramadu', 'Sore di Pantai Lombang']], [2, 'Gili Labak', ['Perahu ±2 jam', 'Snorkeling', 'Kembali ke Surabaya']]],
            ],
            [
                'name' => 'Gili Ketapang & Madakaripura', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 425000, 'featured' => false,
                'summary' => 'Snorkeling di pulau kecil Probolinggo, sorenya air terjun Madakaripura.',
                'description' => 'Perahu dari Pelabuhan Tanjung Tembaga ke Gili Ketapang untuk snorkeling, lalu ke Air Terjun Madakaripura yang tersembunyi di celah tebing.',
                'includes' => $umum."\nPerahu PP\nAlat snorkeling\nMakan siang",
                'excludes' => "Ojek Madakaripura",
                'meeting' => 'Probolinggo / Surabaya',
                'dest' => [1 => ['Gili Ketapang', 'Air Terjun Madakaripura']],
                'it' => [[1, 'Laut & Tebing', ['07.00 Kumpul', 'Perahu ke Gili Ketapang', 'Snorkeling', 'Madakaripura', 'Kembali']]],
            ],

            // ---------- Timur: Situbondo, Jember, Banyuwangi ----------
            [
                'name' => 'Baluran & Pasir Putih Situbondo', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 450000, 'featured' => false,
                'summary' => 'Safari Savana Bekol, Pantai Bama, dan sore di Pasir Putih.',
                'description' => 'Masuk Taman Nasional Baluran untuk melihat savana dan satwa liar seperti rusa dan kerbau, lalu bersantai di Pantai Pasir Putih Situbondo.',
                'includes' => $umum."\nMakan siang",
                'excludes' => "Sewa perahu kaca Pasir Putih",
                'meeting' => 'Banyuwangi / Situbondo',
                'dest' => [1 => ['Taman Nasional Baluran (Savana Bekol)', 'Pantai Bama', 'Pantai Pasir Putih Situbondo']],
                'it' => [[1, 'Savana & Pantai', ['06.00 Penjemputan', 'Savana Bekol', 'Pantai Bama', 'Makan siang', 'Sore di Pasir Putih']]],
            ],
            [
                'name' => 'Snorkeling Bangsring & Pulau Tabuhan', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 325000, 'featured' => false,
                'summary' => 'Snorkeling terumbu karang, rumah apung, dan pulau pasir putih.',
                'description' => 'Wisata bahari di utara Banyuwangi: snorkeling di Bangsring Underwater, lalu ke Pulau Tabuhan dengan pasir putih dan air jernih. Sorenya mampir Pantai Watu Dodol.',
                'includes' => $umum."\nPerahu PP\nAlat snorkeling + pelampung\nMakan siang",
                'excludes' => "Diving (biaya tambahan)",
                'meeting' => 'Dermaga Bangsring',
                'dest' => [1 => ['Bangsring Underwater', 'Pulau Tabuhan', 'Pantai Watu Dodol']],
                'it' => [[1, 'Hari Bahari', ['08.00 Kumpul di Bangsring', 'Snorkeling & rumah apung', 'Ke Pulau Tabuhan', 'Makan siang', 'Sore di Watu Dodol']]],
            ],
            [
                'name' => 'Pantai Selatan Banyuwangi 2D1N', 'acc' => 'Homestay Pulau Merah', 'days' => 2, 'nights' => 1, 'price' => 1100000, 'featured' => false,
                'summary' => 'Hutan trembesi De Djawatan, sunset Pulau Merah, dan Teluk Hijau.',
                'description' => 'Pagi di hutan trembesi De Djawatan, sunset di Pulau Merah, lalu hari kedua trekking/perahu ke Teluk Hijau dan Pantai Wedi Ireng.',
                'includes' => $umum.$pemandu."\n1 malam homestay\nSarapan\nPerahu ke Teluk Hijau",
                'excludes' => "Sewa papan selancar\nMakan siang & malam",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['De Djawatan', 'Pantai Pulau Merah'], 2 => ['Teluk Hijau (Green Bay)', 'Pantai Wedi Ireng', 'Pantai Rajegwesi']],
                'it' => [[1, 'Djawatan & Pulau Merah', ['Penjemputan', 'De Djawatan', 'Sunset Pulau Merah']], [2, 'Teluk Hijau', ['Perahu dari Rajegwesi', 'Teluk Hijau', 'Wedi Ireng', 'Kembali ke kota']]],
            ],
            [
                'name' => 'Alas Purwo & G-Land 3D2N', 'acc' => 'Surf Camp Plengkung', 'days' => 3, 'nights' => 2, 'price' => 1850000, 'featured' => false,
                'summary' => 'Savana banteng Sadengan, Trianggulasi, dan ombak Plengkung.',
                'description' => 'Petualangan ke ujung tenggara Jawa: savana Sadengan, Pantai Trianggulasi, Ngagelan (konservasi penyu), dan dua malam di kamp selancar G-Land.',
                'includes' => $umum.$pemandu."\n2 malam surf camp\nMakan 3x\nTransport ke Plengkung",
                'excludes' => "Kursus selancar\nPengeluaran pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Savana Sadengan', 'Pantai Trianggulasi'], 2 => ['Pantai Plengkung (G-Land)'], 3 => ['Pantai Ngagelan']],
                'it' => [[1, 'Masuk Alas Purwo', ['Perjalanan ±2,5 jam', 'Savana Sadengan', 'Sunset Trianggulasi']], [2, 'G-Land', ['Melihat peselancar di Plengkung', 'Santai di kamp']], [3, 'Ngagelan', ['Konservasi penyu Ngagelan', 'Kembali ke kota']]],
            ],
            [
                'name' => 'Sukamade Turtle Camp 2D1N', 'acc' => 'Wisma Sukamade', 'days' => 2, 'nights' => 1, 'price' => 1250000, 'featured' => false,
                'summary' => 'Melihat penyu bertelur dan melepas tukik di Meru Betiri.',
                'description' => 'Perjalanan off-road ke Taman Nasional Meru Betiri untuk menyaksikan penyu bertelur di malam hari (tidak dijamin, tergantung musim) dan melepas tukik keesokan paginya.',
                'includes' => $umum."\nJip 4x4 off-road\nRanger TN Meru Betiri\n1 malam wisma\nMakan 3x",
                'excludes' => "Pengeluaran pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Taman Nasional Meru Betiri'], 2 => ['Pantai Sukamade (Konservasi Penyu)']],
                'it' => [[1, 'Menuju Sukamade', ['Jip dari Pesanggaran', 'Menyeberang sungai', 'Malam: patroli penyu']], [2, 'Lepas Tukik', ['Pagi melepas tukik', 'Kembali']]],
            ],
            [
                'name' => 'Papuma & Air Terjun Jagir', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 400000, 'featured' => false,
                'summary' => 'Tanjung Papuma di Jember dan air terjun kembar di lereng Ijen.',
                'description' => 'Pagi di Air Terjun Jagir, lalu ke Pantai Papuma dengan pasir putih dan karang-karang besarnya untuk menunggu sunset.',
                'includes' => $umum."\nMakan siang",
                'excludes' => "Pengeluaran pribadi",
                'meeting' => 'Banyuwangi / Jember',
                'dest' => [1 => ['Air Terjun Jagir', 'Pantai Papuma']],
                'it' => [[1, 'Air Terjun & Tanjung', ['07.00 Penjemputan', 'Air Terjun Jagir', 'Perjalanan ke Jember', 'Sunset Papuma']]],
            ],

            // ---------- Paket unggulan ----------
            [
                'name' => 'Explore East Java 5D4N', 'acc' => 'Villa Kota Batu', 'days' => 5, 'nights' => 4, 'price' => 2950000, 'featured' => true,
                'summary' => 'Malang ke Banyuwangi: Coban Rondo, Tumpak Sewu, Bromo, Baluran, dan Ijen.',
                'description' => 'Paket terlengkap untuk kunjungan pertama ke Jawa Timur, menyeberangi provinsi dari barat ke timur: air terjun Malang dan Lumajang, sunrise Bromo, savana Baluran, dan kawah Ijen.',
                'includes' => $umum.$jip.$pemandu."\n4 malam penginapan\nSarapan\nMasker gas Ijen",
                'excludes' => "Tiket pesawat/kereta\nMakan siang & malam",
                'meeting' => 'Malang (stasiun/bandara)',
                'dest' => [1 => ['Coban Rondo'], 2 => ['Air Terjun Tumpak Sewu', 'Goa Tetes'], 3 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir', 'Pasir Berbisik'], 4 => ['Taman Nasional Baluran (Savana Bekol)'], 5 => ['Kawah Ijen']],
                'it' => [[1, 'Malang', ['Penjemputan', 'Coban Rondo', 'Menginap di Batu']], [2, 'Lumajang', ['Tumpak Sewu', 'Goa Tetes', 'Menginap dekat Bromo']], [3, 'Bromo', ['Sunrise Penanjakan', 'Kawah & Pasir Berbisik', 'Perjalanan ke Situbondo']], [4, 'Baluran', ['Safari Savana Bekol', 'Menginap di Banyuwangi']], [5, 'Ijen', ['Blue fire & sunrise', 'Pengantaran']]],
            ],

            // ---------- Open trip (gabung peserta lain, harga flat per orang) ----------
            [
                'type' => 'open', 'schedule' => 'Setiap hari, minimal 2 peserta',
                'name' => 'Open Trip Kawah Ijen Blue Fire', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 250000, 'featured' => true,
                'summary' => 'Cara paling hemat melihat kawah Ijen, berangkat bareng peserta lain.',
                'description' => 'Gabung rombongan open trip ke Ijen. Dijemput di kota Banyuwangi tengah malam, didampingi pemandu lokal sampai kawah.',
                'includes' => "Transport PP dari kota\nTiket masuk Ijen\nPemandu lokal\nMasker gas & senter\nAir mineral",
                'excludes' => "Ojek/troli Ijen\nMakan",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Kawah Ijen']],
                'it' => [[1, 'Blue Fire Ijen', ['00.00 Kumpul', 'Pendakian ±3 km', 'Blue fire & sunrise', '09.00 Kembali']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap hari, minimal 2 peserta',
                'name' => 'Open Trip Bromo Sunrise', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 325000, 'featured' => false,
                'summary' => 'Sharing jip ke Bromo dari Malang: Penanjakan, kawah, dan savana.',
                'description' => 'Satu jip diisi peserta lain (maks. 6 orang) sehingga biaya jauh lebih ringan. Rute sama dengan private trip sunrise Bromo.',
                'includes' => "Jip 4x4 sharing\nTiket kawasan TN BTS\nAir mineral",
                'excludes' => "Transport ke titik kumpul\nKuda\nMakan",
                'meeting' => 'Tumpang, Malang',
                'dest' => [1 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir', 'Bukit Teletubbies Bromo']],
                'it' => [[1, 'Bromo', ['01.30 Kumpul di Tumpang', 'Sunrise Penanjakan', 'Kawah Bromo', 'Bukit Teletubbies', '11.00 Kembali']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap Sabtu & Minggu',
                'name' => 'Open Trip Tumpak Sewu', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 425000, 'featured' => false,
                'summary' => 'Turun ke dasar Tumpak Sewu bareng pemandu, berangkat dari Malang.',
                'description' => 'Open trip akhir pekan ke Tumpak Sewu dan Goa Tetes. Disarankan memakai sandal gunung karena jalur basah.',
                'includes' => "Transport PP dari Malang\nTiket masuk\nPemandu lokal\nAir mineral",
                'excludes' => "Makan",
                'meeting' => 'Malang',
                'dest' => [1 => ['Air Terjun Tumpak Sewu', 'Goa Tetes']],
                'it' => [[1, 'Tumpak Sewu', ['05.00 Kumpul', 'Turun ke dasar air terjun', 'Goa Tetes', 'Kembali sore']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap Sabtu (sesuai kuota konservasi)',
                'name' => 'Open Trip Pantai Tiga Warna & Goa Cina', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 300000, 'featured' => false,
                'summary' => 'Snorkeling di kawasan konservasi Clungup, sore santai di Pantai Goa Cina.',
                'description' => 'Berangkat pagi dari Malang ke Sendang Biru. Kunjungan Tiga Warna mengikuti kuota dan aturan pengelola konservasi (wajib pemandu, sampah dibawa pulang). Setelahnya mampir ke Pantai Goa Cina.',
                'includes' => "Transport PP dari Malang\nTiket & retribusi konservasi\nPemandu lokal\nAlat snorkeling\nAir mineral",
                'excludes' => "Makan\nDokumentasi bawah air",
                'meeting' => 'Malang',
                'dest' => [1 => ['Pantai Tiga Warna', 'Pantai Goa Cina']],
                'it' => [[1, 'Malang Selatan', ['05.00 Kumpul di Malang', '08.00 Registrasi konservasi', 'Snorkeling Tiga Warna', 'Sore di Pantai Goa Cina', '19.00 Kembali']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap Sabtu, berangkat Jumat malam',
                'name' => 'Open Trip Gili Labak dari Surabaya', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 315000, 'featured' => false,
                'summary' => 'Lewat Suramadu ke ujung timur Madura, snorkeling di pulau kecil berair jernih.',
                'description' => 'Berangkat malam dari Surabaya, menyeberang dengan perahu nelayan ke Gili Labak, snorkeling, lalu mampir Pantai Lombang yang dipenuhi cemara udang sebelum kembali.',
                'includes' => "Transport PP dari Surabaya\nPerahu PP\nAlat snorkeling\nPemandu lokal\nAir mineral",
                'excludes' => "Makan\nPengeluaran pribadi",
                'meeting' => 'Surabaya',
                'dest' => [1 => ['Gili Labak', 'Pantai Lombang']],
                'it' => [[1, 'Gili Labak', ['22.00 Kumpul di Surabaya (Jumat)', '05.00 Naik perahu', 'Snorkeling Gili Labak', 'Pantai Lombang', 'Malam tiba di Surabaya']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap Minggu',
                'name' => 'Open Trip Snorkeling Gili Ketapang', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 175000, 'featured' => false,
                'summary' => 'Pulau kecil di lepas pantai Probolinggo, 30 menit naik perahu.',
                'description' => 'Trip setengah hari yang ringan: menyeberang dari Pelabuhan Tanjung Tembaga, snorkeling di sekitar Gili Ketapang, lalu kembali siang hari.',
                'includes' => "Perahu PP\nAlat snorkeling & pelampung\nPemandu lokal\nAir mineral",
                'excludes' => "Transport ke pelabuhan\nMakan",
                'meeting' => 'Pelabuhan Tanjung Tembaga, Probolinggo',
                'dest' => [1 => ['Gili Ketapang']],
                'it' => [[1, 'Gili Ketapang', ['07.00 Kumpul di pelabuhan', 'Snorkeling', 'Keliling pulau', '13.00 Kembali']]],
            ],
            [
                'name' => 'Air Terjun Banyuwangi: Jagir & Telunjuk Raung', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 350000, 'featured' => false,
                'summary' => 'Dua air terjun di kaki Raung dan Ijen dalam sehari, cocok setelah trip Ijen.',
                'description' => 'Rute air terjun yang lebih sepi dari Tumpak Sewu. Air Terjun Jagir dengan beberapa aliran berdampingan, lalu Telunjuk Raung di kaki Gunung Raung.',
                'includes' => $umum.$pemandu,
                'excludes' => "Makan\nOjek lokal (jika jalan rusak)",
                'meeting' => 'Hotel di kota Banyuwangi',
                'dest' => [1 => ['Air Terjun Jagir', 'Air Terjun Telunjuk Raung']],
                'it' => [[1, 'Air Terjun', ['08.00 Penjemputan', 'Air Terjun Jagir', 'Makan siang (biaya sendiri)', 'Telunjuk Raung', '16.00 Kembali']]],
            ],
            [
                'name' => 'Pendakian Gunung Raung 3D2N', 'acc' => null, 'days' => 3, 'nights' => 2, 'price' => 2750000, 'featured' => false,
                'summary' => 'Untuk pendaki berpengalaman: jalur panjang ke puncak kaldera Raung.',
                'description' => 'Pendakian berat yang memerlukan fisik prima dan pengalaman. Didampingi pemandu bersertifikat dan porter. Jalur bisa ditutup oleh pengelola karena cuaca atau status gunung; jadwal menyesuaikan pengumuman resmi.',
                'includes' => "Transport PP dari kota Banyuwangi\nPemandu & porter\nTenda, matras, alat masak\nMakan selama pendakian\nPerizinan",
                'excludes' => "Perlengkapan pribadi (sepatu, jaket, sleeping bag)\nAsuransi pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Pendakian Gunung Raung']],
                'it' => [[1, 'Basecamp – Camp', ['Registrasi & cek kesehatan', 'Pendakian ke camp']], [2, 'Summit', ['Dini hari menuju puncak', 'Kembali ke camp']], [3, 'Turun', ['Turun ke basecamp', 'Antar ke kota']]],
            ],
            [
                'name' => 'Batu Air Terjun: Coban Rondo & Coban Pelangi', 'acc' => 'Villa Kota Batu', 'days' => 2, 'nights' => 1, 'price' => 850000, 'featured' => false,
                'summary' => 'Liburan sejuk di Malang raya: dua air terjun dan menginap di villa Batu.',
                'description' => 'Trip ringan untuk keluarga. Hari pertama ke Coban Rondo lalu menginap di Batu; hari kedua ke Coban Pelangi di jalur menuju Bromo sisi Tumpang.',
                'includes' => $umum."\n1 malam villa Batu\nSarapan",
                'excludes' => "Makan siang & malam\nWahana berbayar",
                'meeting' => 'Malang (stasiun/bandara/hotel)',
                'dest' => [1 => ['Coban Rondo'], 2 => ['Coban Pelangi']],
                'it' => [[1, 'Batu', ['Penjemputan di Malang', 'Coban Rondo', 'Check-in villa']], [2, 'Tumpang', ['Coban Pelangi', 'Antar kembali']]],
            ],
            [
                'name' => 'Telaga Sarangan & Telaga Ngebel 2D1N', 'acc' => 'Penginapan Sarangan', 'days' => 2, 'nights' => 1, 'price' => 900000, 'featured' => false,
                'summary' => 'Dua telaga pegunungan di Jawa Timur bagian barat, udara sejuk kaki Lawu dan Wilis.',
                'description' => 'Perjalanan tenang ke barat Jawa Timur. Bermalam di tepi Telaga Sarangan, lalu melintas ke Ponorogo untuk Telaga Ngebel.',
                'includes' => $umum."\n1 malam penginapan Sarangan\nSarapan",
                'excludes' => "Speedboat & kuda di Sarangan\nMakan siang & malam",
                'meeting' => 'Madiun (stasiun) / Surabaya',
                'dest' => [1 => ['Telaga Sarangan'], 2 => ['Telaga Ngebel']],
                'it' => [[1, 'Sarangan', ['Penjemputan di Madiun', 'Sore di Telaga Sarangan', 'Menginap']], [2, 'Ngebel', ['Pagi di Sarangan', 'Telaga Ngebel', 'Antar kembali']]],
            ],
            [
                'name' => 'Air Terjun Sedudo Nganjuk', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 375000, 'featured' => false,
                'summary' => 'Air terjun tinggi di lereng Wilis, trip sehari dari Kediri/Nganjuk.',
                'description' => 'Trip sehari ke Air Terjun Sedudo dengan jalur pendek dari area parkir. Cocok untuk keluarga.',
                'includes' => $umum,
                'excludes' => "Makan",
                'meeting' => 'Stasiun Nganjuk / Kediri',
                'dest' => [1 => ['Air Terjun Sedudo']],
                'it' => [[1, 'Sedudo', ['07.00 Penjemputan', 'Air Terjun Sedudo', '14.00 Kembali']]],
            ],
            [
                'name' => 'De Djawatan & Sunset Pulau Merah', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 400000, 'featured' => false,
                'summary' => 'Hutan trembesi raksasa di Benculuk, ditutup sunset di Pantai Pulau Merah.',
                'description' => 'Trip santai di Banyuwangi selatan: berjalan di bawah pohon trembesi De Djawatan, lalu ke Pantai Pulau Merah untuk sunset dengan bukit kecil di depan pantai.',
                'includes' => $umum,
                'excludes' => "Makan\nSewa payung/kursi pantai",
                'meeting' => 'Hotel di kota Banyuwangi',
                'dest' => [1 => ['De Djawatan', 'Pantai Pulau Merah']],
                'it' => [[1, 'Banyuwangi Selatan', ['11.00 Penjemputan', 'De Djawatan', 'Pantai Pulau Merah', 'Sunset', '20.00 Kembali']]],
            ],
            [
                'name' => 'Pantai Selatan Banyuwangi: Wedi Ireng & Rajegwesi 2D1N', 'acc' => 'Homestay Pulau Merah', 'days' => 2, 'nights' => 1, 'price' => 1050000, 'featured' => false,
                'summary' => 'Trekking pantai berpasir putih dan teluk nelayan di sisi selatan Banyuwangi.',
                'description' => 'Hari pertama trekking ringan ke Pantai Wedi Ireng, menginap dekat Pulau Merah. Hari kedua ke Pantai Rajegwesi di gerbang TN Meru Betiri.',
                'includes' => $umum.$pemandu."\n1 malam homestay\nSarapan",
                'excludes' => "Perahu ke Wedi Ireng (opsional)\nMakan siang & malam",
                'meeting' => 'Hotel di kota Banyuwangi',
                'dest' => [1 => ['Pantai Wedi Ireng'], 2 => ['Pantai Rajegwesi']],
                'it' => [[1, 'Wedi Ireng', ['Penjemputan pagi', 'Trekking ke Wedi Ireng', 'Menginap']], [2, 'Rajegwesi', ['Pantai Rajegwesi', 'Antar kembali']]],
            ],
        ];

        $result = [];
        foreach ($paket as $p) {
            $type = $p['type'] ?? 'private';

            // Private trip: harga bertingkat (makin banyak peserta makin murah). Open trip: flat.
            $tiers = $type === 'private' ? [
                // Faktor dari pola harga pasar private trip (lihat docs/sumber-harga.md), dibulatkan ke Rp5.000.
                ['min_pax' => 2, 'price' => (int) (round($p['price'] * 2.0 / 5000) * 5000)],
                ['min_pax' => 4, 'price' => (int) (round($p['price'] * 1.3 / 5000) * 5000)],
                ['min_pax' => 6, 'price' => $p['price']],
                ['min_pax' => 10, 'price' => (int) (round($p['price'] * 0.85 / 5000) * 5000)],
            ] : [];

            $package = Package::create([
                'trip_type' => $type, 'schedule' => $p['schedule'] ?? null,
                'name' => $p['name'], 'slug' => Str::slug($p['name']),
                'accommodation_id' => $p['acc'] ? $acc[$p['acc']]->id : null,
                'duration_days' => $p['days'], 'duration_nights' => $p['nights'],
                'price' => $tiers ? min(array_column($tiers, 'price')) : $p['price'], // "mulai dari"
                'min_pax' => $type === 'open' ? 1 : 2, 'max_pax' => $type === 'open' ? 20 : 15,
                'summary' => $p['summary'], 'description' => $p['description'],
                'includes' => $p['includes'], 'excludes' => $p['excludes'],
                'itinerary' => array_map(fn ($i) => ['day' => $i[0], 'title' => $i[1], 'activities' => $i[2]], $p['it']),
                'meeting_point' => $p['meeting'], 'is_featured' => $p['featured'], 'is_active' => true,
            ]);

            $sync = [];
            foreach ($p['dest'] as $day => $names) {
                foreach ($names as $name) {
                    $sync[$this->dest[$name]->id] = ['day' => $day];
                }
            }
            $package->destinations()->sync($sync);
            $package->prices()->createMany($tiers);
            $result[] = $package->load('prices');
        }

        $this->assignUniqueCovers($result);

        return $result;
    }

    /**
     * Setiap paket diberi foto sampul berbeda: diambil dari destinasi di dalamnya
     * yang fotonya belum dipakai paket lain (supaya kartu paket tidak kembar).
     */
    private function assignUniqueCovers(array $packages): void
    {
        Storage::disk('public')->deleteDirectory('paket');
        $paketPhotos = database_path('data/photos-paket');

        // 1) Paket yang punya foto khusus (mis. paket Ijen: blue fire, sunrise kawah).
        foreach ($packages as $package) {
            $file = $paketPhotos.'/'.$package->slug.'.jpg';
            if (is_file($file)) {
                $path = 'paket/'.$package->slug.'.jpg';
                Storage::disk('public')->put($path, file_get_contents($file));
                $package->update(['photo' => $path]);
            }
        }

        // 2) Paket lain: foto destinasi DI DALAM paket itu, dibagi dengan bipartite matching
        //    (algoritma Kuhn) supaya sebanyak mungkin paket mendapat foto unik yang sesuai isinya.
        $rest = collect($packages)->filter(fn ($p) => ! $p->photo)->values();
        //    Kandidat = file foto utama destinasi + foto galeri tambahan destinasi yang sama
        //    (photos-galeri/{slug}-{n}.jpg), jadi tetap foto asli lokasi di dalam paket.
        $options = $rest->map(fn ($p) => $p->destinations()->whereNotNull('photo')->get()
            ->sortBy(fn ($d) => [$d->pivot->day, $d->is_hidden_gem ? 1 : 0])
            ->flatMap(fn ($d) => [
                Storage::disk('public')->path($d->photo),
                ...glob(database_path("data/photos-galeri/{$d->slug}-*.jpg")),
            ])->unique()->values()->all())->all();

        $owner = []; // foto => index paket
        $assign = function (int $i, array &$seen) use (&$assign, &$owner, $options): bool {
            foreach ($options[$i] as $photo) {
                if (isset($seen[$photo])) {
                    continue;
                }
                $seen[$photo] = true;
                if (! isset($owner[$photo]) || $assign($owner[$photo], $seen)) {
                    $owner[$photo] = $i;

                    return true;
                }
            }

            return false;
        };
        foreach (array_keys($options) as $i) {
            $seen = [];
            $assign($i, $seen);
        }

        foreach ($owner as $photo => $i) {
            $package = $rest[$i];
            $path = 'paket/'.$package->slug.'.jpg';
            Storage::disk('public')->put($path, file_get_contents($photo));
            $package->update(['photo' => $path]);
        }
    }

    // ================= Add-on =================
    /** @return array<int, Addon> */
    private function seedAddons(): array
    {
        return collect([
            ['Sewa Kuda Lautan Pasir Bromo', 'Kuda dari parkir jip sampai tangga kawah Bromo (sekali jalan, tarif bisa berubah di lokasi).', 150000, 'orang', $this->dest['Gunung Bromo & Lautan Pasir']->id],
            ['Ojek/Troli Gunung Ijen', 'Troli dorong naik-turun jalur Ijen (Paltuding–bibir kawah) untuk yang tidak kuat mendaki. Tarif lapangan Rp800 rb–1,5 jt, bisa ditawar.', 1150000, 'orang', $this->dest['Kawah Ijen']->id],
            ['Porter Pendakian Semeru', 'Porter pembawa barang untuk trekking Ranu Kumbolo (maks. 20 kg).', 350000, 'grup', $this->dest['Ranu Kumbolo']->id],
            ['Sewa Jaket Gunung & Sarung Tangan', 'Untuk Bromo, Ijen, dan Ranu Kumbolo yang suhunya bisa di bawah 5°C.', 50000, 'orang', null],
            ['Sewa Alat Snorkeling Premium', 'Masker full-face + fins + kamera action.', 75000, 'orang', null],
            ['Dokumentasi Foto & Video', 'Fotografer pendamping + file edit dikirim via Google Drive.', 500000, 'grup', null],
            ['Drone Footage', 'Video udara 1–2 menit di destinasi yang mengizinkan drone.', 750000, 'grup', null],
            ['Jemput Bandara Juanda / Stasiun Surabaya', 'Penjemputan dari Surabaya ke titik awal paket (1 mobil).', 650000, 'grup', null],
            ['Jemput Bandara / Stasiun Malang', 'Penjemputan dari Bandara Abdul Rachman Saleh atau Stasiun Malang (1 mobil).', 250000, 'grup', null],
        ])->map(fn ($a) => Addon::create([
            'name' => $a[0], 'description' => $a[1], 'price' => $a[2], 'unit' => $a[3], 'destination_id' => $a[4], 'is_active' => true,
        ]))->all();
    }

    // ================= User, pesanan, pembayaran, ulasan =================
    private function seedUsersAndOrders(array $packages, array $addons): User
    {
        $admin = new User(['name' => 'Admin EastJava', 'email' => 'admin@eastjava.test', 'phone' => '081200000001', 'password' => 'password']);
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $wisatawan = collect([
            ['Budi Santoso', 'budi'], ['Sari Wulandari', 'sari'], ['Rizky Pratama', 'rizky'], ['Dewi Lestari', 'dewi'],
            ['Andi Saputra', 'andi'], ['Nadia Putri', 'nadia'], ['Fajar Nugroho', 'fajar'], ['Intan Permata', 'intan'],
            ['Yoga Firmansyah', 'yoga'], ['Maya Anggraini', 'maya'], ['Dimas Kurniawan', 'dimas'], ['Rina Marlina', 'rina'],
        ])->map(fn ($u, $i) => User::create([
            'name' => $u[0],
            'email' => $u[1].'@eastjava.test',
            'phone' => '0813'.str_pad((string) (10000000 + $i * 1111111), 8, '0', STR_PAD_LEFT),
            'password' => 'password',
        ]));

        $komentar = [
            5 => ['Blue fire-nya luar biasa, pemandu sabar banget nemenin.', 'Itinerary rapi, semua tepat waktu. Recommended!', 'Pengalaman terbaik selama di Jawa Timur.', 'Penginapannya bersih dan dekat lokasi, mantap.'],
            4 => ['Seru, cuma perjalanannya lumayan jauh.', 'Bagus, next mau coba paket Bromo.', 'Spot fotonya keren-keren, driver ramah.'],
            3 => ['Cukup oke, tapi cuaca kurang mendukung.', 'Lumayan, semoga jadwal jemput lebih tepat waktu.'],
        ];
        $bukti = 'bukti-bayar/contoh.png';
        Storage::disk('public')->put($bukti, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));

        // ±70 pesanan dari 6 bulan lalu sampai 1 bulan ke depan.
        for ($i = 0; $i < 70; $i++) {
            $user = $wisatawan->random();
            $package = $packages[mt_rand(0, count($packages) - 1)];
            $travel = today()->subDays(mt_rand(-30, 180));
            $created = $travel->copy()->subDays(mt_rand(3, 20))->setTime(mt_rand(7, 22), mt_rand(0, 59));
            if ($created->isFuture()) {
                $created = now()->subHours(mt_rand(1, 48));
            }
            $pax = mt_rand(2, 6);

            $chosen = collect($addons)->filter(fn () => mt_rand(1, 100) <= 18);
            $rows = $chosen->mapWithKeys(fn (Addon $a) => [$a->id => [
                'quantity' => $a->quantityFor($pax), 'price' => $a->price, 'subtotal' => $a->price * $a->quantityFor($pax),
            ]]);
            $addonsTotal = (int) $rows->sum('subtotal');
            $perPax = $package->priceFor($pax);
            $total = $perPax * $pax + $addonsTotal;

            $past = $travel->isPast();
            $roll = mt_rand(1, 100);
            $status = match (true) {
                $roll <= 10 => Order::STATUS_CANCELLED,
                $past => Order::STATUS_DONE,
                $roll <= 35 => Order::STATUS_PENDING,
                default => Order::STATUS_CONFIRMED,
            };

            $order = Order::create([
                'code' => 'EJ-'.$created->format('ymd').'-'.strtoupper(Str::random(4)),
                'user_id' => $user->id, 'package_id' => $package->id,
                'travel_date' => $travel, 'pax' => $pax, 'price_per_pax' => $perPax,
                'addons_total' => $addonsTotal, 'total_price' => $total,
                'contact_name' => $user->name, 'contact_phone' => $user->phone,
                // Titik jemput mengikuti titik kumpul paket (mt_rand tetap dipanggil agar urutan data acak tidak berubah).
                'pickup_point' => [$package->meeting_point, mt_rand(0, 3)][0],
                'status' => $status,
            ]);
            $order->forceFill(['created_at' => $created, 'updated_at' => $created])->save();
            $order->addons()->attach($rows->all());

            $dp = (int) ceil($total * config('wisata.dp_percent') / 100);
            $verified = fn ($when) => ['status' => Payment::STATUS_VERIFIED, 'verified_by' => $admin->id, 'verified_at' => $when];

            if ($status === Order::STATUS_DONE) {
                $order->payments()->create(['type' => 'dp', 'amount' => $dp, 'proof_photo' => $bukti] + $verified($created->copy()->addHours(3)));
                $order->payments()->create(['type' => 'pelunasan', 'amount' => $total - $dp, 'proof_photo' => $bukti] + $verified($travel->copy()->subDays(1)->setTime(10, 0)));

                if (mt_rand(1, 100) <= 70) {
                    $rating = [5, 5, 5, 4, 4, 3][mt_rand(0, 5)];
                    Review::create([
                        'order_id' => $order->id, 'user_id' => $user->id, 'package_id' => $package->id,
                        'rating' => $rating, 'comment' => $komentar[$rating][mt_rand(0, count($komentar[$rating]) - 1)],
                    ]);
                }
            } elseif ($status === Order::STATUS_CONFIRMED) {
                $lunas = mt_rand(0, 1) === 1;
                $order->payments()->create(['type' => $lunas ? 'lunas' : 'dp', 'amount' => $lunas ? $total : $dp, 'proof_photo' => $bukti] + $verified($created->copy()->addHours(2)));
            } elseif ($status === Order::STATUS_PENDING && mt_rand(0, 1) === 1) {
                // Menunggu verifikasi admin, supaya halaman verifikasi pembayaran ada isinya.
                $order->payments()->create(['type' => 'dp', 'amount' => $dp, 'proof_photo' => $bukti, 'status' => Payment::STATUS_PENDING]);
            }
        }

        return $admin;
    }

    // ================= Artikel / tips =================
    private function seedArticles(User $admin): void
    {
        $articles = [
            ['Tips Mendaki Kawah Ijen untuk Melihat Blue Fire', 'Kawah Ijen', 20,
                'Jam berangkat, perlengkapan wajib, dan aturan terbaru agar pendakian blue fire aman dan nyaman.',
                "Blue fire Kawah Ijen hanya terlihat saat gelap, jadi pendakian dimulai sekitar pukul 01.00 dari Paltuding. Jalur sepanjang ±3 km cukup menanjak di 2 km pertama, lalu landai menuju bibir kawah.\n\nPerlengkapan wajib: jaket tebal (suhu bisa 5°C), sepatu bersol kuat, senter kepala, dan masker gas. Masker biasanya sudah disediakan pemandu karena asap belerang bisa sangat pekat.\n\nPengelola mewajibkan surat keterangan sehat untuk pendaki, dan jalur bisa ditutup sewaktu-waktu jika aktivitas gas meningkat. Pastikan selalu bersama pemandu lokal dan ikuti instruksinya saat turun ke dasar kawah.\n\nTidak kuat mendaki? Tersedia ojek/troli dorong dengan tarif tambahan. Setelah blue fire, tunggu sunrise di bibir kawah untuk melihat danau asam berwarna toska."],
            ['Open Trip atau Private Trip, Pilih yang Mana?', null, 14,
                'Bedanya bukan cuma harga. Kenali kelebihan masing-masing sebelum memesan.',
                "Open trip berarti kamu bergabung dengan peserta lain dalam satu rombongan. Harganya flat per orang dan biasanya paling hemat, cocok untuk solo traveler atau berdua. Kekurangannya: jadwal dan rute sudah ditentukan.\n\nPrivate trip berarti satu kendaraan dan pemandu khusus untuk rombonganmu. Jadwal bisa disesuaikan, berhenti di mana saja untuk foto, dan lebih nyaman untuk keluarga. Harga per orang turun saat jumlah peserta bertambah, jadi rombongan 6–10 orang sering hampir semurah open trip.\n\nDi Explore EastJava, harga private trip ditampilkan per jumlah peserta di halaman paket, dan totalnya langsung dihitung otomatis saat kamu mengisi form pemesanan."],
            ['Panduan Sunrise Bromo: Penanjakan, Jip, dan Tiket', 'Penanjakan 1 (Sunrise Point)', 9,
                'Jam berangkat, pilihan titik kumpul, dan apa yang perlu disiapkan untuk sunrise Bromo.',
                "Sunrise Bromo dilihat dari Penanjakan 1 atau bukit-bukit di sekitarnya. Jip biasanya berangkat sekitar pukul 03.00 dari Cemoro Lawang (Probolinggo) atau Tumpang (Malang), karena kendaraan pribadi tidak boleh masuk lautan pasir.\n\nSuhu dini hari bisa di bawah 10°C, bahkan mendekati 0°C di musim kemarau. Bawa jaket tebal, sarung tangan, dan kupluk.\n\nSetelah sunrise, jip turun ke lautan pasir. Dari parkir jip ke tangga kawah sekitar 1,5 km, bisa jalan kaki atau naik kuda. Tiket kawasan TN Bromo Tengger Semeru dibeli secara daring dan harganya berbeda untuk hari kerja dan akhir pekan, jadi cek situs resmi sebelum berangkat.\n\nKawasan bisa ditutup saat upacara adat Yadnya Kasada atau saat aktivitas vulkanik meningkat."],
            ['Mendaki ke Ranu Kumbolo: Kuota, Izin, dan Persiapan', 'Ranu Kumbolo', 6,
                'Ranu Kumbolo bukan tempat piknik biasa: ada kuota, izin, dan aturan yang wajib dipatuhi.',
                "Ranu Kumbolo berada di jalur pendakian Gunung Semeru, sekitar 10 km dari Ranu Pani. Pendakian memerlukan izin (SIMAKSI) yang dipesan daring, surat keterangan sehat, dan mengikuti kuota harian.\n\nJalur bisa ditutup sewaktu-waktu, misalnya saat musim hujan, kebakaran hutan, atau saat status Gunung Semeru naik. Selalu cek pengumuman resmi Balai Besar TN Bromo Tengger Semeru sebelum berangkat.\n\nBawa sampahmu turun kembali. Danau ini adalah sumber air pendaki, jadi jangan mandi atau mencuci dengan sabun di danau."],
            ['Waktu Terbaik ke Bromo, Ijen, dan Pantai Selatan', 'Taman Nasional Baluran (Savana Bekol)', 2,
                'Musim kemarau vs musim hujan: kapan Bromo paling cerah, kapan savana menghijau.',
                "Musim kemarau (sekitar Mei–Oktober) adalah waktu terbaik untuk Bromo, Ijen, dan Semeru karena langit lebih cerah dan peluang sunrise bagus lebih besar. Savana Baluran berubah kuning keemasan.\n\nMusim hujan (sekitar November–April) membuat Bukit Teletubbies Bromo dan Kawah Wurung menghijau. Namun jalur Ijen dan Semeru kadang ditutup saat cuaca buruk, air terjun bisa keruh, dan ombak pantai selatan lebih tinggi.\n\nHindari libur panjang jika ingin suasana sepi. Akhir pekan di Bromo dan Tumpak Sewu bisa sangat ramai."],
            ['Turun ke Dasar Tumpak Sewu: Jalur, Persiapan, dan Waktu Terbaik', 'Air Terjun Tumpak Sewu', 30,
                'Tumpak Sewu bisa dinikmati dari atas atau turun ke dasar. Ini yang perlu kamu tahu sebelum memilih.',
                "Tumpak Sewu di perbatasan Lumajang dan Malang punya dua cara menikmati: dari panorama di atas tebing, atau turun ke dasar lembah. Jalur ke dasar curam, licin, dan memakai tangga serta pegangan tali di beberapa bagian.\n\nPakai sandal gunung atau sepatu bersol karet, bawa kantong kedap air untuk ponsel, dan siapkan baju ganti karena cipratan air sangat deras. Turun ke dasar sebaiknya bersama pemandu lokal.\n\nWaktu terbaik adalah pagi hari saat cuaca cerah. Saat hujan deras, jalur ke dasar bisa ditutup demi keamanan. Dari dasar, banyak pengunjung lanjut ke Goa Tetes yang lokasinya berdekatan."],
            ['Snorkeling di Pantai Tiga Warna: Aturan Konservasi yang Wajib Diikuti', 'Pantai Tiga Warna', 26,
                'Pantai Tiga Warna di Malang selatan adalah kawasan konservasi. Kunjungan dibatasi dan wajib didampingi pemandu.',
                "Pantai Tiga Warna berada di kawasan konservasi Clungup (Sendang Biru, Malang). Nama 'tiga warna' berasal dari gradasi air laut yang terlihat berbeda di tiap kedalaman.\n\nPengelola membatasi jumlah dan durasi kunjungan, mewajibkan pemandu, dan memeriksa barang bawaan yang berpotensi menjadi sampah. Sampah yang dibawa masuk harus dibawa keluar lagi.\n\nSaat snorkeling, jangan menginjak atau menyentuh karang. Reservasi sebaiknya dilakukan jauh hari, terutama untuk akhir pekan."],
            ['Safari Savana Bekol di Taman Nasional Baluran', 'Pantai Bama', 18,
                'Baluran dijuluki "Africa van Java". Tips melihat satwa liar dan menikmati Pantai Bama.',
                "Taman Nasional Baluran di Situbondo terkenal dengan Savana Bekol berlatar Gunung Baluran. Di musim kemarau rumputnya menguning sehingga suasananya mirip savana Afrika.\n\nSatwa yang sering terlihat antara lain rusa, kerbau liar, monyet ekor panjang, dan berbagai burung. Waktu terbaik melihat satwa adalah pagi dan sore hari.\n\nDari Bekol, jalan berlanjut ke Pantai Bama yang tenang, cocok untuk istirahat. Jaga jarak dengan satwa dan jangan memberi makan monyet."],
            ['Gili Labak: Pulau Kecil Berair Jernih di Ujung Timur Madura', 'Gili Labak', 12,
                'Cara ke Gili Labak dari Surabaya, berapa lama perjalanan perahu, dan apa yang perlu dibawa.',
                "Gili Labak adalah pulau kecil di Kabupaten Sumenep yang terkenal dengan pasir putih dan air jernih untuk snorkeling.\n\nDari Surabaya, perjalanan darat melewati Jembatan Suramadu menuju Sumenep, lalu dilanjutkan dengan perahu nelayan. Lama penyeberangan tergantung titik keberangkatan dan kondisi laut.\n\nFasilitas di pulau terbatas, jadi bawa air minum, sunblock, dan uang tunai secukupnya. Hindari berangkat saat ombak tinggi dan ikuti arahan nakhoda perahu."],
            ['Pantai Klayar dan Pesona Karst Pacitan', 'Pantai Klayar', 8,
                'Batu karang raksasa, "seruling samudra", dan pantai-pantai cantik di pesisir selatan Pacitan.',
                "Pacitan berada di ujung barat daya Jawa Timur dan dikenal sebagai daerah karst. Pantai Klayar punya batu karang besar dan celah karang yang kadang mengeluarkan semburan air saat ombak besar, dijuluki 'seruling samudra'.\n\nOmbak pantai selatan kuat. Jangan berenang jauh dan hindari berdiri terlalu dekat dengan tepi karang.\n\nDalam satu hari, Klayar bisa dipadukan dengan Pantai Srau dan Gua Tabuhan yang lokasinya masih satu jalur."],
            ['Kawah Wurung: Bukit Hijau Tanpa Kawah di Bondowoso', 'Kawah Wurung', 4,
                'Tidak ada kawah di Kawah Wurung. Yang ada justru perbukitan savana hijau yang luas.',
                "Kawah Wurung berada di dataran tinggi Ijen sisi Bondowoso. Namanya berarti 'kawah yang gagal', karena bentuknya cekungan berbukit tanpa aktivitas kawah.\n\nDi musim hujan perbukitannya hijau, sedangkan di musim kemarau rumputnya kecokelatan. Sunrise dan sore hari adalah waktu terbaik untuk foto.\n\nKawah Wurung sering digabung dengan pendakian Kawah Ijen karena lokasinya searah."],
            ['Melihat Penyu Bertelur di Sukamade, Meru Betiri', 'Pantai Sukamade (Konservasi Penyu)', 1,
                'Perjalanan off-road ke pantai konservasi penyu di Taman Nasional Meru Betiri.',
                "Pantai Sukamade di Taman Nasional Meru Betiri adalah lokasi pendaratan penyu, termasuk penyu hijau. Petugas konservasi memantau penyu bertelur di malam hari dan merawat telur sampai menetas.\n\nPerjalanan ke Sukamade menempuh jalan rusak dan menyeberang sungai, sehingga biasanya memakai jip 4x4. Saat menunggu penyu, ikuti instruksi petugas: tidak memakai senter terang dan tidak memakai flash kamera.\n\nMelihat penyu bertelur tidak bisa dijamin karena tergantung musim dan kondisi alam."],
            ['Air Terjun Madakaripura: Tirai Air di Tebing Probolinggo', 'Air Terjun Madakaripura', 3,
                'Air terjun di ujung ngarai sempit dekat Bromo. Siapkan diri untuk basah kuyup.',
                "Madakaripura berada di Kecamatan Lumbang, Probolinggo, dan sering digabung dengan trip Bromo. Air terjun utama berada di ujung ngarai sempit, sehingga dari tebing di sekelilingnya turun tirai-tirai air seperti hujan.\n\nDari area parkir, perjalanan dilanjutkan dengan berjalan kaki menyusuri sungai dan bebatuan. Bawa jas hujan atau baju ganti, dan simpan ponsel di kantong kedap air.\n\nSaat musim hujan debit air besar dan jalur bisa ditutup karena risiko banjir bandang. Ikuti arahan pemandu dan pengelola setempat."],
            ['Pantai Papuma: Tanjung Karang dan Pasir Putih di Jember', 'Pantai Papuma', 5,
                'Papuma dikenal dengan batu karang besar di tepi pantai dan sunset dari Bukit Siti Hinggil.',
                "Pantai Papuma berada di Kecamatan Wuluhan, Jember. Pantainya berpasir putih dengan beberapa batu karang besar yang menjadi ikon foto, dan perahu nelayan sering bersandar di sisi pantai.\n\nUntuk pemandangan dari atas, naik ke Bukit Siti Hinggil di dekat pantai. Sunset dari sana menjadi favorit pengunjung.\n\nOmbak pantai selatan bisa kuat. Berenanglah hanya di area yang aman dan perhatikan rambu dari petugas."],
            ['Teluk Hijau Banyuwangi: Cara ke Sana dan Tips Berkunjung', 'Teluk Hijau (Green Bay)', 7,
                'Teluk berair hijau toska di TN Meru Betiri, bisa dicapai lewat trekking atau perahu.',
                "Teluk Hijau atau Green Bay berada di kawasan Taman Nasional Meru Betiri, Banyuwangi. Warna airnya hijau toska dengan pasir putih dan air terjun kecil di salah satu sisinya.\n\nAda dua cara ke sana: trekking melewati hutan dari Pantai Rajegwesi, atau menyewa perahu nelayan. Jalur trekking cukup naik-turun, jadi pakai alas kaki yang nyaman.\n\nKarena berada di kawasan taman nasional, bawa kembali semua sampahmu. Perhatikan kondisi ombak sebelum berenang."],
            ['Telaga Sarangan: Danau Sejuk di Kaki Gunung Lawu', 'Telaga Sarangan', 10,
                'Danau pegunungan di Magetan, cocok untuk liburan keluarga yang ingin udara dingin.',
                "Telaga Sarangan berada di Kecamatan Plaosan, Magetan, di lereng Gunung Lawu. Udaranya sejuk sepanjang tahun, terutama pagi dan malam.\n\nAktivitas yang populer adalah berkeliling telaga dengan speedboat atau menunggang kuda. Penginapan tersedia di sekitar telaga, jadi bisa menikmati suasana pagi saat kabut masih turun.\n\nSarangan bisa digabung dengan Telaga Ngebel di Ponorogo dalam satu trip dua hari."],
            ['De Djawatan: Hutan Trembesi Raksasa di Banyuwangi', 'De Djawatan', 16,
                'Pohon trembesi tua dengan cabang penuh tanaman paku, jadi latar foto yang teduh.',
                "De Djawatan berada di Benculuk, Kecamatan Cluring, Banyuwangi. Kawasan ini dulunya tempat penimbunan kayu dan kini dikenal karena deretan pohon trembesi besar yang cabangnya dipenuhi tanaman paku dan lumut.\n\nWaktu terbaik berkunjung adalah pagi atau sore saat cahaya matahari masuk dari sela-sela daun. Area ini datar, jadi cocok untuk semua umur.\n\nDe Djawatan searah dengan jalan menuju pantai-pantai selatan Banyuwangi, sehingga bisa dipadukan dengan Pantai Pulau Merah dalam satu hari."],
            ['Snorkeling di Bangsring Underwater, Banyuwangi', 'Bangsring Underwater', 22,
                'Wisata bahari yang dikelola nelayan setempat, dekat Selat Bali.',
                "Bangsring Underwater berada di Kecamatan Wongsorejo, Banyuwangi utara, menghadap Selat Bali. Kawasan ini dikelola kelompok nelayan setempat yang juga menjaga terumbu karang.\n\nSelain snorkeling di dekat pantai, pengunjung bisa menyewa perahu ke Pulau Tabuhan atau Pulau Menjangan yang lebih jauh.\n\nIkuti aturan dasar snorkeling: jangan menginjak atau mengambil karang, pakai pelampung jika belum mahir berenang, dan dengarkan arahan pemandu."],
            ['Gua Tabuhan Pacitan: Gua yang Batunya Bisa Berbunyi', 'Gua Tabuhan', 24,
                'Gua karst di Pacitan yang terkenal dengan stalaktit yang berbunyi saat dipukul.',
                "Gua Tabuhan berada di Kecamatan Punung, Pacitan. Namanya berasal dari kata 'tabuh' karena beberapa stalaktit di dalamnya mengeluarkan bunyi seperti gamelan saat dipukul oleh pemandu setempat.\n\nGua ini termasuk mudah ditelusuri, tetapi lantainya bisa licin. Pakai alas kaki yang tidak licin dan bawa senter.\n\nLokasinya searah dengan pantai-pantai Pacitan seperti Klayar dan Srau, sehingga cocok dijadikan satu rute."],
            ['Pasir Berbisik: Lautan Pasir Bromo di Siang Hari', 'Pasir Berbisik', 28,
                'Kenapa disebut berbisik, kapan waktu terbaik, dan apa yang perlu disiapkan di lautan pasir.',
                "Pasir Berbisik adalah sebutan untuk bagian lautan pasir di kaldera Tengger, Bromo. Saat angin bertiup, butiran pasir yang terbawa angin menimbulkan suara desir halus.\n\nKebanyakan trip Bromo melewati Pasir Berbisik setelah sunrise dan kunjungan ke kawah. Siang hari angin bisa membawa debu pasir, jadi bawa masker dan kacamata.\n\nKendaraan pribadi tidak disarankan masuk ke lautan pasir. Gunakan jip 4x4 bersama pengemudi lokal yang hafal jalurnya."],
        ];

        $credits = json_decode((string) @file_get_contents(database_path('data/photo-credits.json')), true) ?: [];

        foreach ($articles as [$title, $destination, $daysAgo, $excerpt, $body]) {
            // Sampul khusus artikel (foto Commons) jika ada; kreditnya ditulis di akhir artikel.
            $slug = Str::slug($title);
            $cover = null;
            $file = database_path("data/photos-artikel/{$slug}.jpg");
            if (is_file($file)) {
                $cover = "artikel/{$slug}.jpg";
                Storage::disk('public')->put($cover, file_get_contents($file));
                if ($credit = $credits["artikel/{$slug}"] ?? null) {
                    $body .= "

Foto sampul: \"{$credit['title']}\" oleh {$credit['author']} ({$credit['license']}), via Wikimedia Commons.";
                }
            }

            Article::create([
                'user_id' => $admin->id,
                'destination_id' => $destination ? $this->dest[$destination]->id : null,
                'title' => $title, 'slug' => $slug, 'cover' => $cover,
                'excerpt' => $excerpt, 'body' => $body,
                'published_at' => now()->subDays($daysAgo),
            ]);
        }
    }

    // ================= Foto galeri tambahan =================
    /** Foto kedua/ketiga destinasi (kredit di photo-credits.json, kunci "galeri/{slug}-{n}"). */
    private function seedGallery(): void
    {
        Storage::disk('public')->deleteDirectory('galeri');
        foreach (glob(database_path('data/photos-galeri/*.jpg')) as $file) {
            Storage::disk('public')->put('galeri/'.basename($file), file_get_contents($file));
        }
    }

    // ================= Pesan masuk (contoh) =================
    private function seedMessages(): void
    {
        Message::create(['name' => 'Hendra Wijaya', 'phone' => '081234567001', 'subject' => 'kerjasama', 'body' => 'Kami pengelola homestay di Ranu Pani. Apakah bisa menjadi penginapan mitra untuk paket Semeru?']);
        Message::create(['name' => 'Laras Ayu', 'phone' => '081234567002', 'email' => 'laras@contoh.test', 'subject' => 'custom', 'body' => 'Kami 25 mahasiswa, mau trip Bromo dan Tumpak Sewu 2 hari. Bisa dibuatkan paket custom?']);
        Message::create(['name' => 'Tono', 'phone' => '081234567003', 'subject' => 'umum', 'body' => 'Apakah open trip Ijen tetap jalan kalau hujan?', 'read_at' => now()->subDay()]);
    }
}
