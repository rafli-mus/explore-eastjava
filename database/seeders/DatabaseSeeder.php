<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Message;
use App\Models\Vehicle;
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
 * kategori + 50an destinasi Banyuwangi (dan Bromo sebagai tambahan), penginapan, paket wisata,
 * add-on, akun admin & wisatawan, serta riwayat pesanan ±6 bulan (untuk grafik & laporan).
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
        $this->seedVehicles();
        $this->seedArticles($admin);
        $this->seedMessages();
    }

    // ================= Kategori & destinasi =================
    private function seedDestinations(): void
    {
        $data = require database_path('data/destinations.php');
        $credits = json_decode((string) @file_get_contents(database_path('data/photo-credits.json')), true) ?: [];

        $descriptions = [
            'Gunung & Kawah' => 'Gunung api, kawah, dan titik sunrise terbaik.',
            'Pantai' => 'Pantai pasir putih, ombak selancar, sampai teluk tersembunyi.',
            'Pulau & Bawah Laut' => 'Snorkeling, diving, dan pulau-pulau kecil di Selat Bali.',
            'Air Terjun' => 'Air terjun di lereng Ijen dan Raung.',
            'Hutan & Taman Nasional' => 'Hutan tropis, savana, dan konservasi satwa.',
            'Budaya & Desa Wisata' => 'Budaya Osing, tari Gandrung, dan desa wisata.',
            'Agrowisata & Kopi' => 'Kebun kopi, cengkeh, dan agrowisata.',
            'Religi & Sejarah' => 'Pura, masjid, klenteng, dan situs sejarah Blambangan.',
            'Kota & Rekreasi' => 'Taman kota dan wisata rekreasi keluarga.',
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
                'kabupaten' => $row['kabupaten'] ?? 'Banyuwangi',
                'description' => $row['description'],
                'ticket_price' => $row['ticket'],
                'opening_hours' => $row['hours'],
                'latitude' => $row['lat'],
                'longitude' => $row['lng'],
                'photo' => $photo,
                'photo_credit' => $credit ? "{$credit['author']} ({$credit['license']}) via Wikimedia Commons" : null,
                'photo_source' => $credit['source'] ?? null,
                'is_hidden_gem' => $row['hidden'],
                'is_addon' => $row['addon'] ?? false,
                'is_active' => true,
            ]);
        }
    }

    // ================= Penginapan =================
    /** @return array<string, Accommodation> */
    private function seedAccommodations(): array
    {
        $rows = [
            ['Ketapang Indah Hotel', 'resort', 4, 'Kalipuro', 500000, 'Kolam renang, Restoran, Pantai pribadi, Wi-Fi, Parkir', 'Resort tepi Selat Bali dengan pemandangan Pulau Bali, dekat Pelabuhan Ketapang.'],
            ['Aston Banyuwangi Hotel', 'hotel', 4, 'Banyuwangi', 450000, 'Kolam renang, Restoran, Gym, Wi-Fi, AC', 'Hotel bintang 4 di pusat kota, cocok sebagai basecamp ke Ijen dan pantai.'],
            ['El Royale Hotel Banyuwangi', 'hotel', 4, 'Banyuwangi', 420000, 'Kolam renang, Restoran, Wi-Fi, AC', 'Hotel modern dekat Taman Blambangan dan pusat kuliner.'],
            ['Dialoog Banyuwangi', 'hotel', 4, 'Kalipuro', 650000, 'Kolam renang infinity, Restoran, Wi-Fi, Pantai', 'Hotel butik tepi pantai dengan konsep kreatif dan sunrise menghadap Bali.'],
            ['Jiwa Jawa Resort Ijen', 'resort', 4, 'Licin', 900000, 'Restoran, Wi-Fi, Taman, Air panas', 'Resort di kaki Ijen, paling dekat untuk pendakian blue fire tengah malam.'],
            ['Homestay Tamansari Ijen', 'homestay', null, 'Licin', 200000, 'Sarapan, Air panas, Parkir', 'Homestay warga Desa Tamansari, 30 menit ke Paltuding (pos pendakian Ijen).'],
            ['Homestay Osing Kemiren', 'homestay', null, 'Glagah', 175000, 'Sarapan khas Osing, Wi-Fi, Parkir', 'Menginap di rumah adat Osing, bisa ikut ngopi bareng warga Kemiren.'],
            ['Pulau Merah Homestay', 'homestay', null, 'Pesanggaran', 250000, 'Sarapan, Kipas angin, Dekat pantai', 'Homestay sederhana 3 menit jalan kaki ke Pantai Pulau Merah.'],
            ['Pulau Merah Beach Villa', 'villa', null, 'Pesanggaran', 800000, 'Kolam renang, Dapur, AC, Wi-Fi', 'Villa tepi pantai untuk keluarga atau rombongan kecil.'],
            ['G-Land Surf Camp', 'surf camp', null, 'Tegaldlimo', 1200000, 'Makan 3x, Listrik genset, Sewa papan selancar', 'Kamp selancar di dalam Alas Purwo, menghadap ombak kelas dunia Plengkung.'],
            ['Wisma Sukamade', 'guesthouse', null, 'Pesanggaran', 300000, 'Makan, Kipas angin, Pemandu ranger', 'Penginapan sederhana dekat pantai pendaratan penyu Sukamade (Meru Betiri).'],
            ['Margo Utomo Agro Resort', 'resort', 3, 'Kalibaru', 550000, 'Kolam renang, Restoran, Kebun', 'Resort agro di Kalibaru di tengah kebun kopi dan cengkeh.'],
            ['Homestay AC Kota Banyuwangi', 'homestay', null, 'Banyuwangi', 250000, 'AC, Wi-Fi, Sarapan, Parkir', 'Homestay ber-AC di tengah kota, dekat kuliner dan titik jemput open trip.'],
            ['Bangsring Beach Guesthouse', 'guesthouse', null, 'Wongsorejo', 275000, 'Sarapan, AC, Dekat dermaga', 'Guesthouse dekat dermaga Bangsring Underwater, praktis untuk snorkeling pagi.'],
            ['Cemara Indah Hotel Bromo', 'hotel', 2, 'Sukapura', 600000, 'Restoran, Air panas, Pemandangan kaldera', 'Hotel di Cemoro Lawang, bibir kaldera Bromo (untuk ekstensi Bromo).'],
        ];

        $result = [];
        foreach ($rows as [$name, $type, $stars, $kec, $price, $fac, $desc]) {
            $result[$name] = Accommodation::create([
                'name' => $name, 'slug' => Str::slug($name), 'type' => $type, 'stars' => $stars,
                'kecamatan' => $kec, 'kabupaten' => $kec === 'Sukapura' ? 'Probolinggo' : 'Banyuwangi',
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
        $pemandu = "\nPemandu lokal berlisensi";

        $paket = [
            [
                'name' => 'Ijen Blue Fire Midnight Trip', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 450000, 'featured' => true,
                'summary' => 'Berangkat tengah malam, lihat api biru dan sunrise di kawah Ijen.',
                'description' => 'Paket favorit wisatawan: dijemput dari hotel di kota Banyuwangi sekitar pukul 00.00, mendaki 3 km dari Paltuding, menyaksikan fenomena blue fire yang hanya ada di dua tempat di dunia, lalu menikmati sunrise dan danau kawah toska.',
                'includes' => $umum.$pemandu."\nMasker gas\nSenter kepala\nSnack + teh hangat",
                'excludes' => "Ojek/troli Ijen (opsional)\nMakan siang\nTip pemandu",
                'meeting' => 'Hotel di kota Banyuwangi',
                'dest' => [1 => ['Kawah Ijen']],
                'it' => [[1, 'Blue Fire & Sunrise Ijen', ['00.00 Penjemputan di hotel', '01.30 Tiba di Paltuding, mulai pendakian', '03.30 Turun ke kawah melihat blue fire', '05.30 Sunrise di bibir kawah', '09.00 Kembali ke hotel']]],
            ],
            [
                'name' => 'Ijen, Djawatan & Kampung Osing 2D1N', 'acc' => 'Homestay Osing Kemiren', 'days' => 2, 'nights' => 1, 'price' => 1150000, 'featured' => true,
                'summary' => 'Kombinasi Ijen, hutan trembesi De Djawatan, dan budaya Osing.',
                'description' => 'Rasakan tiga wajah Banyuwangi dalam dua hari: kawah Ijen, hutan trembesi raksasa De Djawatan yang mirip latar film fantasi, dan menginap di rumah adat Desa Kemiren sambil belajar budaya Osing.',
                'includes' => $umum.$pemandu."\n1 malam homestay Osing\nSarapan & makan malam khas Osing\nMasker gas Ijen",
                'excludes' => "Tiket pesawat/kereta\nPengeluaran pribadi",
                'meeting' => 'Stasiun Ketapang / Bandara Banyuwangi',
                'dest' => [1 => ['De Djawatan', 'Desa Adat Osing Kemiren', 'Taman Gandrung Terakota'], 2 => ['Kawah Ijen', 'Air Terjun Jagir']],
                'it' => [[1, 'Djawatan & Budaya Osing', ['Penjemputan', 'Foto di hutan trembesi De Djawatan', 'Sore di Gandrung Terakota', 'Malam: kopi & kuliner Osing di Kemiren']], [2, 'Ijen & Air Terjun', ['00.30 Berangkat ke Ijen', 'Blue fire & sunrise', 'Siang mampir Air Terjun Jagir', 'Pengantaran']]],
            ],
            [
                'name' => 'Pesona Banyuwangi Selatan 2D1N', 'acc' => 'Pulau Merah Homestay', 'days' => 2, 'nights' => 1, 'price' => 1250000, 'featured' => true,
                'summary' => 'Sunset Pulau Merah, Teluk Hijau, dan pantai-pantai tersembunyi.',
                'description' => 'Jelajah pesisir selatan: sunset di Pulau Merah, trekking ke Teluk Hijau berair hijau toska, plus Pantai Mustika dan Wedi Ireng yang masih sepi.',
                'includes' => $umum.$pemandu."\n1 malam homestay dekat Pulau Merah\nMakan 3x\nPerahu ke Teluk Hijau",
                'excludes' => "Sewa papan selancar\nPengeluaran pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Pantai Pulau Merah', 'Pantai Mustika'], 2 => ['Teluk Hijau (Green Bay)', 'Pantai Wedi Ireng', 'Pantai Rajegwesi']],
                'it' => [[1, 'Menuju Pesisir Selatan', ['Berangkat pagi dari kota (±2,5 jam)', 'Santai di Pantai Mustika', 'Sunset di Pulau Merah']], [2, 'Teluk Hijau', ['Perahu dari Rajegwesi', 'Berenang di Teluk Hijau', 'Mampir Wedi Ireng', 'Kembali ke kota']]],
            ],
            [
                'name' => 'Snorkeling Bangsring & Pulau Tabuhan', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 375000, 'featured' => false,
                'summary' => 'Snorkeling terumbu karang, rumah apung, dan pulau pasir putih.',
                'description' => 'Wisata bahari di utara Banyuwangi: snorkeling di Bangsring Underwater, berenang bareng hiu di rumah apung, lalu ke Pulau Tabuhan dengan pasir putih dan air jernih.',
                'includes' => $umum."\nPerahu PP\nAlat snorkeling + pelampung\nMakan siang seafood\nDokumentasi underwater",
                'excludes' => "Diving (biaya tambahan)\nPengeluaran pribadi",
                'meeting' => 'Dermaga Bangsring',
                'dest' => [1 => ['Bangsring Underwater', 'Pulau Tabuhan']],
                'it' => [[1, 'Hari Bahari', ['08.00 Kumpul di Bangsring', 'Snorkeling & rumah apung', 'Ke Pulau Tabuhan', 'Makan siang seafood', '15.00 Kembali']]],
            ],
            [
                'name' => 'Menjangan Island Hopping 2D1N', 'acc' => 'Bangsring Beach Guesthouse', 'days' => 2, 'nights' => 1, 'price' => 1350000, 'featured' => false,
                'summary' => 'Snorkeling di Menjangan + Tabuhan, menginap dekat dermaga.',
                'description' => 'Snorkeling di salah satu spot terbaik Indonesia, Pulau Menjangan, berangkat dari Banyuwangi. Hari kedua santai ke Tabuhan dan Watu Dodol.',
                'includes' => $umum."\nPerahu PP\nAlat snorkeling\n1 malam guesthouse\nMakan 3x",
                'excludes' => "Retribusi TN Bali Barat untuk WNA\nPengeluaran pribadi",
                'meeting' => 'Dermaga Bangsring',
                'dest' => [1 => ['Snorkeling Pulau Menjangan (via Banyuwangi)'], 2 => ['Pulau Tabuhan', 'Pantai Watu Dodol']],
                'it' => [[1, 'Pulau Menjangan', ['Penyeberangan ±1 jam', 'Snorkeling 2 spot', 'Makan siang di pulau']], [2, 'Tabuhan & Watu Dodol', ['Pagi ke Tabuhan', 'Foto di Watu Dodol', 'Pengantaran']]],
            ],
            [
                'name' => 'Alas Purwo & G-Land Adventure 3D2N', 'acc' => 'G-Land Surf Camp', 'days' => 3, 'nights' => 2, 'price' => 2650000, 'featured' => true,
                'summary' => 'Hutan tertua di Jawa, savana banteng, dan ombak legendaris Plengkung.',
                'description' => 'Petualangan ke ujung tenggara Jawa: savana Sadengan dengan kawanan banteng, Pantai Pancur, Trianggulasi, dan menginap di kamp selancar G-Land.',
                'includes' => $umum.$pemandu."\n2 malam surf camp\nMakan 3x\nJeep/truk ke Plengkung",
                'excludes' => "Kursus selancar\nPengeluaran pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Taman Nasional Alas Purwo', 'Savana Sadengan', 'Pantai Trianggulasi'], 2 => ['Pantai Plengkung (G-Land)', 'Pantai Pancur'], 3 => ['Pantai Ngagelan', 'Pura Agung Blambangan']],
                'it' => [[1, 'Masuk Alas Purwo', ['Perjalanan ±2,5 jam', 'Melihat banteng di Sadengan', 'Sunset Trianggulasi']], [2, 'G-Land', ['Melihat peselancar di Plengkung', 'Air tawar Pantai Pancur']], [3, 'Penyu & Pura', ['Konservasi penyu Ngagelan', 'Pura Agung Blambangan', 'Kembali ke kota']]],
            ],
            [
                'name' => 'Sukamade Turtle Camp 2D1N', 'acc' => 'Wisma Sukamade', 'days' => 2, 'nights' => 1, 'price' => 1600000, 'featured' => false,
                'summary' => 'Melihat penyu bertelur dan melepas tukik di Meru Betiri.',
                'description' => 'Perjalanan off-road ke Taman Nasional Meru Betiri untuk menyaksikan penyu hijau bertelur di malam hari dan melepas tukik ke laut keesokan paginya.',
                'includes' => $umum."\nJeep 4x4 off-road\nRanger TN Meru Betiri\n1 malam wisma\nMakan 3x",
                'excludes' => "Pengeluaran pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Taman Nasional Meru Betiri', 'Pantai Rajegwesi'], 2 => ['Pantai Sukamade (Konservasi Penyu)', 'Teluk Hijau (Green Bay)']],
                'it' => [[1, 'Menuju Sukamade', ['Jeep dari Pesanggaran', 'Menyeberang sungai', 'Malam: patroli penyu bertelur']], [2, 'Lepas Tukik', ['Pagi melepas tukik', 'Mampir Teluk Hijau', 'Kembali']]],
            ],
            [
                'name' => 'Air Terjun Songgon Trip', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 325000, 'featured' => false,
                'summary' => 'Tiga air terjun tersembunyi di lereng Raung dalam sehari.',
                'description' => 'Untuk pencinta alam: Telunjuk Raung, Kembar Arum, dan Lider di Songgon. Trekking ringan, jalur hijau, air dingin pegunungan.',
                'includes' => $umum.$pemandu."\nMakan siang\nAsuransi perjalanan",
                'excludes' => "Pengeluaran pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Air Terjun Telunjuk Raung', 'Air Terjun Kembar Arum', 'Air Terjun Lider', 'Rowo Bayu']],
                'it' => [[1, 'Trekking Air Terjun', ['07.00 Penjemputan', 'Telunjuk Raung', 'Kembar Arum', 'Makan siang', 'Rowo Bayu', 'Pengantaran']]],
            ],
            [
                'name' => 'Budaya Osing & Kopi Banyuwangi', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 350000, 'featured' => false,
                'summary' => 'Desa adat Osing, batik Gajah Oling, kebun kopi, dan tari Gandrung.',
                'description' => 'Tur budaya santai: belajar membatik motif Gajah Oling, ngopi di Kampung Kopi Gombengsari, berkeliling Kemiren, dan menonton pertunjukan di Gandrung Terakota.',
                'includes' => $umum.$pemandu."\nWorkshop batik\nMakan siang khas Osing\nCicip kopi",
                'excludes' => "Belanja oleh-oleh",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Kampung Batik Gajah Oling Temenggungan', 'Kampung Kopi Gombengsari', 'Desa Adat Osing Kemiren', 'Taman Gandrung Terakota']],
                'it' => [[1, 'Sehari Jadi Orang Osing', ['Membatik di Temenggungan', 'Ngopi di Gombengsari', 'Keliling Kemiren', 'Sore di Gandrung Terakota']]],
            ],
            [
                'name' => 'City Tour & Kuliner Banyuwangi', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 250000, 'featured' => false,
                'summary' => 'Taman Blambangan, Pantai Boom, Klenteng, Masjid Agung, dan kuliner khas.',
                'description' => 'Keliling kota Banyuwangi: museum, taman kota, tempat ibadah bersejarah, sunset di Pantai Boom Marina, dan berburu rujak soto serta nasi tempong.',
                'includes' => $umum."\nMakan siang nasi tempong\nRujak soto",
                'excludes' => "Pengeluaran pribadi",
                'meeting' => 'Hotel di kota Banyuwangi',
                'dest' => [1 => ['Museum Blambangan', 'Taman Blambangan', 'Masjid Agung Baiturrahman', 'Klenteng Hoo Tong Bio', 'Pantai Boom Marina']],
                'it' => [[1, 'Kota Gandrung', ['Museum & Taman Blambangan', 'Masjid Agung & Klenteng', 'Kuliner siang', 'Sunset Pantai Boom']]],
            ],
            [
                'name' => 'Explore Banyuwangi 3D2N', 'acc' => 'Aston Banyuwangi Hotel', 'days' => 3, 'nights' => 2, 'price' => 2150000, 'featured' => true,
                'summary' => 'Ijen, snorkeling Tabuhan, Djawatan, dan Pulau Merah dalam 3 hari.',
                'description' => 'Paket paling lengkap untuk kunjungan pertama: gunung, laut, hutan, dan pantai selatan. Menginap 2 malam di hotel bintang 4 di kota.',
                'includes' => $umum.$pemandu."\n2 malam hotel bintang 4\nSarapan hotel + makan siang\nAlat snorkeling\nMasker gas Ijen",
                'excludes' => "Tiket pesawat/kereta\nMakan malam\nPengeluaran pribadi",
                'meeting' => 'Stasiun Ketapang / Bandara Banyuwangi',
                'dest' => [1 => ['Bangsring Underwater', 'Pulau Tabuhan', 'Pantai Watu Dodol'], 2 => ['Kawah Ijen', 'Desa Adat Osing Kemiren', 'De Djawatan'], 3 => ['Pantai Pulau Merah', 'Pantai Mustika']],
                'it' => [[1, 'Laut Utara', ['Penjemputan', 'Snorkeling Bangsring & Tabuhan', 'Check-in hotel']], [2, 'Ijen & Djawatan', ['Blue fire Ijen', 'Istirahat', 'Sore di Kemiren']], [3, 'Pantai Selatan', ['De Djawatan', 'Pulau Merah', 'Pengantaran']]],
            ],
            [
                'name' => 'Complete Banyuwangi 4D3N', 'acc' => 'Ketapang Indah Hotel', 'days' => 4, 'nights' => 3, 'price' => 3450000, 'featured' => true,
                'summary' => 'Ijen, Alas Purwo, Teluk Hijau, Menjangan, dan budaya Osing.',
                'description' => 'Paket premium 4 hari mengitari seluruh Banyuwangi: utara (Menjangan), barat (Ijen), selatan (Teluk Hijau & Pulau Merah), dan timur (Alas Purwo). Bisa disambung ekstensi Bromo.',
                'includes' => $umum.$pemandu."\n3 malam resort tepi pantai\nMakan 3x\nPerahu & alat snorkeling\nMasker gas Ijen",
                'excludes' => "Tiket pesawat/kereta\nPengeluaran pribadi",
                'meeting' => 'Stasiun Ketapang / Bandara Banyuwangi',
                'dest' => [1 => ['Snorkeling Pulau Menjangan (via Banyuwangi)', 'Pantai Watu Dodol'], 2 => ['Kawah Ijen', 'Air Terjun Jagir', 'Desa Adat Osing Kemiren'], 3 => ['Taman Nasional Alas Purwo', 'Savana Sadengan', 'Pura Agung Blambangan'], 4 => ['De Djawatan', 'Teluk Hijau (Green Bay)', 'Pantai Pulau Merah']],
                'it' => [[1, 'Menjangan', ['Snorkeling Menjangan', 'Sunset Watu Dodol']], [2, 'Ijen & Osing', ['Blue fire', 'Air Terjun Jagir', 'Malam di Kemiren']], [3, 'Alas Purwo', ['Banteng Sadengan', 'Pura Agung Blambangan']], [4, 'Selatan', ['De Djawatan', 'Teluk Hijau', 'Sunset Pulau Merah', 'Pengantaran']]],
            ],

            // ---------- Private trip tambahan (rute favorit operator lokal) ----------
            [
                'name' => 'Ijen & Baluran Full Day', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 650000, 'featured' => false,
                'summary' => 'Blue fire Ijen dini hari, siangnya safari savana "Africa van Java".',
                'description' => 'Rute sehari paling padat dan paling dicari: mendaki Ijen tengah malam, istirahat sarapan, lalu jeep menyusuri Savana Bekol dan Pantai Bama di Taman Nasional Baluran.',
                'includes' => $umum.$pemandu."\nJeep Baluran\nMasker gas & senter\nSarapan",
                'excludes' => "Makan siang\nTip pemandu",
                'meeting' => 'Hotel di kota Banyuwangi',
                'dest' => [1 => ['Kawah Ijen', 'Taman Nasional Baluran (Savana Bekol)', 'Pantai Bama']],
                'it' => [[1, 'Kawah ke Savana', ['00.00 Penjemputan', 'Blue fire & sunrise Ijen', 'Sarapan', 'Jeep Savana Bekol', 'Pantai Bama', '16.00 Kembali']]],
            ],
            [
                'name' => 'Djawatan, Baluran & Kawah Wurung 2D1N', 'acc' => 'Homestay AC Kota Banyuwangi', 'days' => 2, 'nights' => 1, 'price' => 900000, 'featured' => false,
                'summary' => 'Hutan trembesi, savana Baluran, dan sunrise di bukit hijau Kawah Wurung.',
                'description' => 'Paket santai tanpa pendakian berat. Cocok untuk keluarga dan pemburu foto: hutan De Djawatan, jeep di Baluran, lalu sunrise di savana Kawah Wurung.',
                'includes' => $umum."\nJeep Baluran & Kawah Wurung\n1 malam homestay AC\nSarapan",
                'excludes' => "Makan siang & malam\nPengeluaran pribadi",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['De Djawatan', 'Taman Nasional Baluran (Savana Bekol)'], 2 => ['Kawah Wurung', 'Pendopo Sabha Swagata Blambangan']],
                'it' => [[1, 'Hutan & Savana', ['De Djawatan pagi', 'Jeep Baluran', 'Check-in homestay']], [2, 'Sunrise Kawah Wurung', ['03.30 Berangkat', 'Sunrise di savana', 'Mampir Pendopo Sabha Swagata', 'Pengantaran']]],
            ],

            // ---------- Overland Bromo–Ijen (format favorit wisatawan dari Surabaya/Bali) ----------
            [
                'name' => 'Overland Bromo–Ijen 3D2N dari Surabaya', 'acc' => 'Cemara Indah Hotel Bromo', 'days' => 3, 'nights' => 2, 'price' => 2350000, 'featured' => true,
                'summary' => 'Jemput di Surabaya, sunrise Bromo, Madakaripura, lalu blue fire Ijen dan antar ke Banyuwangi/Bali.',
                'description' => 'Rute klasik Jawa Timur satu arah: dijemput di Bandara Juanda atau Stasiun Surabaya, menginap di bibir kaldera Bromo, keesokan harinya sunrise Penanjakan dan jeep ke lautan pasir, mampir Air Terjun Madakaripura, lalu ke Banyuwangi untuk blue fire Ijen. Selesai di Pelabuhan Ketapang, siap menyeberang ke Bali.',
                'includes' => $umum.$pemandu."
Jeep 4x4 Bromo
1 malam hotel Bromo + 1 malam hotel Banyuwangi
Sarapan
Masker gas & senter Ijen",
                'excludes' => "Tiket pesawat/kereta
Makan siang & malam
Tiket ferry ke Bali",
                'meeting' => 'Bandara Juanda / Stasiun Surabaya Gubeng',
                'dest' => [1 => ['Air Terjun Madakaripura'], 2 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir', 'Pasir Berbisik', 'Bukit Teletubbies Bromo'], 3 => ['Kawah Ijen']],
                'it' => [[1, 'Surabaya – Bromo', ['Penjemputan Surabaya', 'Air Terjun Madakaripura', 'Check-in hotel Cemoro Lawang']], [2, 'Bromo – Banyuwangi', ['03.30 Jeep ke Penanjakan', 'Kawah Bromo & Pasir Berbisik', 'Bukit Teletubbies', 'Perjalanan ±6 jam ke Banyuwangi']], [3, 'Ijen – Ketapang', ['00.30 Ke Paltuding', 'Blue fire & sunrise Ijen', 'Antar ke Pelabuhan Ketapang / hotel']]],
            ],
            [
                'name' => 'Ijen–Bromo–Tumpak Sewu 4D3N dari Bali', 'acc' => 'Cemara Indah Hotel Bromo', 'days' => 4, 'nights' => 3, 'price' => 3150000, 'featured' => false,
                'summary' => 'Start dari Bali: Ijen, Bromo, dan air terjun Tumpak Sewu, selesai di Surabaya.',
                'description' => 'Untuk yang berlibur di Bali dan ingin melihat gunung api Jawa Timur. Dijemput di Gilimanuk/Ketapang, blue fire Ijen, sunrise Bromo, lalu turun ke dasar Tumpak Sewu sebelum diantar ke Surabaya.',
                'includes' => $umum.$pemandu."
Jeep 4x4 Bromo
3 malam hotel
Sarapan
Masker gas Ijen",
                'excludes' => "Tiket ferry Bali–Jawa
Makan siang & malam",
                'meeting' => 'Pelabuhan Ketapang (dari Gilimanuk)',
                'dest' => [1 => ['Pantai Watu Dodol'], 2 => ['Kawah Ijen'], 3 => ['Penanjakan 1 (Sunrise Point)', 'Gunung Bromo & Lautan Pasir'], 4 => ['Air Terjun Tumpak Sewu']],
                'it' => [[1, 'Bali – Banyuwangi', ['Penjemputan di Ketapang', 'Sunset Watu Dodol', 'Istirahat']], [2, 'Ijen', ['Blue fire', 'Perjalanan ke Bromo']], [3, 'Bromo', ['Sunrise Penanjakan', 'Kawah Bromo', 'Ke Lumajang']], [4, 'Tumpak Sewu – Surabaya', ['Trekking Tumpak Sewu', 'Antar ke Surabaya']]],
            ],

            // ---------- Open trip (gabung peserta lain, harga flat per orang) ----------
            [
                'type' => 'open', 'schedule' => 'Setiap hari, minimal 2 peserta',
                'name' => 'Open Trip Kawah Ijen Blue Fire', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 250000, 'featured' => true,
                'summary' => 'Cara paling hemat melihat api biru Ijen, berangkat bareng peserta lain.',
                'description' => 'Gabung rombongan open trip ke Ijen. Dijemput di kota Banyuwangi tengah malam, didampingi pemandu lokal sampai kawah.',
                'includes' => "Jeep/transport PP dari kota\nTiket masuk Ijen\nPemandu lokal\nMasker gas & senter\nAir mineral",
                'excludes' => "Ojek/troli Ijen\nMakan",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Kawah Ijen']],
                'it' => [[1, 'Blue Fire Ijen', ['00.00 Kumpul', 'Pendakian 3 km', 'Blue fire & sunrise', '09.00 Kembali']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap Sabtu & Minggu',
                'name' => 'Open Trip Jeep Djawatan & Baluran', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 450000, 'featured' => false,
                'summary' => 'Satu jeep untuk dua ikon: hutan trembesi dan savana Baluran.',
                'description' => 'Open trip jeep sehari dari hutan De Djawatan ke Taman Nasional Baluran, termasuk Savana Bekol dan Pantai Bama.',
                'includes' => "Jeep + driver\nTiket masuk\nAir mineral",
                'excludes' => "Makan siang",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['De Djawatan', 'Taman Nasional Baluran (Savana Bekol)', 'Pantai Bama']],
                'it' => [[1, 'Jeep Tour', ['07.00 Kumpul', 'De Djawatan', 'Savana Bekol', 'Pantai Bama', '16.00 Kembali']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap Sabtu',
                'name' => 'Open Trip Kawah Wurung & Baluran', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 650000, 'featured' => false,
                'summary' => 'Sunrise di bukit savana Kawah Wurung, siang safari Baluran.',
                'description' => 'Open trip untuk pemburu lanskap: berangkat dini hari ke Kawah Wurung, lanjut savana Baluran.',
                'includes' => "Jeep + driver\nTiket & retribusi savana\nAir mineral",
                'excludes' => "Makan",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['Kawah Wurung', 'Taman Nasional Baluran (Savana Bekol)']],
                'it' => [[1, 'Savana ke Savana', ['03.00 Kumpul', 'Sunrise Kawah Wurung', 'Baluran', 'Kembali sore']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap hari (cuaca mendukung)',
                'name' => 'Open Trip Snorkeling Menjangan & Tabuhan', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 350000, 'featured' => false,
                'summary' => 'Snorkeling 2 pulau, foto underwater, dan lunch box.',
                'description' => 'Open trip snorkeling dari dermaga Banyuwangi ke Pulau Menjangan dan Pulau Tabuhan bersama peserta lain.',
                'includes' => "Perahu PP\nAlat snorkeling\nPemandu snorkeling\nFoto underwater\nLunch box",
                'excludes' => "Transport ke dermaga",
                'meeting' => 'Dermaga Bangsring',
                'dest' => [1 => ['Snorkeling Pulau Menjangan (via Banyuwangi)', 'Pulau Tabuhan']],
                'it' => [[1, 'Island Hopping', ['07.30 Kumpul dermaga', 'Snorkeling Menjangan', 'Pulau Tabuhan', '15.00 Kembali']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Setiap Minggu',
                'name' => 'Open Trip Green Island, Djawatan & Pulau Merah', 'acc' => null, 'days' => 1, 'nights' => 0, 'price' => 550000, 'featured' => false,
                'summary' => 'Hutan trembesi pagi, island hopping Green Island, sunset Pulau Merah.',
                'description' => 'Sehari penuh di Banyuwangi selatan: De Djawatan, perahu ke Green Island dan Spot T, lalu sunset di Pulau Merah.',
                'includes' => "Transport AC\nPerahu ke Green Island\nTiket masuk\nAir mineral",
                'excludes' => "Makan",
                'meeting' => 'Kota Banyuwangi',
                'dest' => [1 => ['De Djawatan', 'Pulau Hijau (Green Island)', 'Pantai Mustika', 'Pantai Pulau Merah']],
                'it' => [[1, 'Selatan Sehari', ['06.00 Kumpul', 'De Djawatan', 'Perahu ke Green Island', 'Sunset Pulau Merah']]],
            ],
            [
                'type' => 'open', 'schedule' => 'Berangkat setiap Jumat',
                'name' => 'Open Trip Keliling Banyuwangi 3D2N', 'acc' => 'Homestay AC Kota Banyuwangi', 'days' => 3, 'nights' => 2, 'price' => 1550000, 'featured' => true,
                'summary' => 'Green Island, Pulau Merah, Menjangan, Baluran, dan blue fire Ijen dalam 3 hari.',
                'description' => 'Open trip terlengkap: gabung peserta lain dari seluruh Indonesia, menginap di homestay AC, semua destinasi utama Banyuwangi tercover.',
                'includes' => $umum."\n2 malam homestay AC\nPerahu & alat snorkeling\nJeep Baluran\nMasker gas Ijen\nAsuransi",
                'excludes' => "Makan di luar jadwal\nPengeluaran pribadi",
                'meeting' => 'Stasiun Ketapang',
                'dest' => [1 => ['De Djawatan', 'Pantai Mustika', 'Pulau Hijau (Green Island)', 'Pantai Pulau Merah'], 2 => ['Snorkeling Pulau Menjangan (via Banyuwangi)', 'Pulau Tabuhan', 'Taman Nasional Baluran (Savana Bekol)'], 3 => ['Kawah Ijen']],
                'it' => [[1, 'Selatan', ['Djawatan', 'Green Island', 'Sunset Pulau Merah']], [2, 'Laut & Savana', ['Menjangan & Tabuhan', 'Baluran sore']], [3, 'Ijen', ['Blue fire', 'Pengantaran']]],
            ],
        ];

        $result = [];
        foreach ($paket as $p) {
            $type = $p['type'] ?? 'private';

            // Private trip: harga bertingkat (makin banyak peserta makin murah). Open trip: flat.
            $tiers = $type === 'private' ? [
                ['min_pax' => 2, 'price' => (int) round($p['price'] * 1.35, -3)],
                ['min_pax' => 4, 'price' => (int) round($p['price'] * 1.12, -3)],
                ['min_pax' => 6, 'price' => $p['price']],
                ['min_pax' => 10, 'price' => (int) round($p['price'] * 0.9, -3)],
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
        $used = [];

        foreach ($packages as $package) {
            $candidate = $package->destinations()->whereNotNull('photo')->get()
                ->sortBy(fn ($d) => [$d->pivot->day, $d->is_hidden_gem ? 1 : 0])
                ->first(fn ($d) => ! isset($used[$d->photo]))
                // Semua foto destinasinya sudah jadi sampul paket lain: pakai foto destinasi
                // lain yang belum terpakai, utamakan kategori yang sama.
                ?? Destination::whereNotNull('photo')->where('is_addon', false)->get()
                    ->sortBy(fn ($d) => $package->destinations->pluck('category_id')->contains($d->category_id) ? 0 : 1)
                    ->first(fn ($d) => ! isset($used[$d->photo]));

            if ($candidate) {
                $used[$candidate->photo] = true;
                $path = 'paket/'.$package->slug.'.jpg';
                Storage::disk('public')->copy($candidate->photo, $path);
                $package->update(['photo' => $path]);
            }
        }
    }

    // ================= Add-on =================
    /** @return array<int, Addon> */
    private function seedAddons(): array
    {
        $bromo = $this->dest['Gunung Bromo & Lautan Pasir']->id;

        return collect([
            ['Ekstensi Bromo Sunrise (1 hari)', 'Lanjut ke Bromo: jeep, sunrise Penanjakan, kawah, Pasir Berbisik & Bukit Teletubbies. Termasuk transfer Banyuwangi–Bromo.', 950000, 'orang', $bromo],
            ['Ekstensi Bromo + Menginap Cemoro Lawang', 'Ekstensi Bromo plus 1 malam hotel di bibir kaldera (Cemara Indah).', 1450000, 'orang', $bromo],
            ['Dokumentasi Foto & Video', 'Fotografer pendamping + file edit dikirim via Google Drive.', 500000, 'grup', null],
            ['Drone Footage', 'Video udara 1–2 menit di destinasi utama (jika diizinkan).', 750000, 'grup', null],
            ['Sewa Alat Snorkeling Premium', 'Masker full-face + fins + kamera action.', 75000, 'orang', null],
            ['Ojek Gunung Ijen', 'Ojek/troli naik-turun jalur Ijen untuk yang tidak kuat mendaki.', 400000, 'orang', $this->dest['Kawah Ijen']->id],
            ['Jemput Bandara/Stasiun Luar Kota', 'Penjemputan dari Bandara Juanda atau Stasiun Surabaya.', 1500000, 'grup', null],
            ['Antar Jemput Bandara Banyuwangi', 'Jemput & antar Bandara Blimbingsari ke hotel (1 mobil).', 200000, 'grup', null],
            ['Fotografer Profesional', 'Fotografer pendamping sepanjang trip + 100 foto edit.', 300000, 'grup', null],
            ['Ekstensi Tumpak Sewu & Madakaripura', 'Tambahan 1 hari ke dua air terjun ikonik Jawa Timur (transport + tiket).', 850000, 'orang', $this->dest['Air Terjun Tumpak Sewu']->id],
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
            5 => ['Blue fire-nya luar biasa, pemandu sabar banget nemenin.', 'Itinerary rapi, semua tepat waktu. Recommended!', 'Pengalaman terbaik selama di Banyuwangi.', 'Penginapannya bersih dan dekat lokasi, mantap.'],
            4 => ['Seru, cuma perjalanan ke selatan lumayan jauh.', 'Bagus, makanannya enak. Next mau ambil ekstensi Bromo.', 'Spot fotonya keren-keren, driver ramah.'],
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
                'pickup_point' => ['Stasiun Ketapang', 'Bandara Banyuwangi', 'Hotel di kota Banyuwangi', 'Pelabuhan Ketapang'][mt_rand(0, 3)],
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

    // ================= Armada sewa mobil =================
    private function seedVehicles(): void
    {
        $rows = [
            ['Toyota Avanza / Daihatsu Xenia', 'mpv', 6, 550000, 'MPV favorit untuk keluarga kecil. Termasuk driver & BBM dalam kota, 12 jam.'],
            ['Toyota Innova Reborn', 'mpv', 6, 750000, 'Kabin lega dan nyaman untuk perjalanan jauh (Ijen, Baluran, Pulau Merah).'],
            ['Toyota Fortuner', 'suv', 6, 1300000, 'SUV tangguh untuk jalur menanjak dan tamu VIP.'],
            ['Toyota Hiace Commuter', 'minibus', 14, 1200000, 'Minibus untuk rombongan kantor/kampus hingga 14 orang.'],
            ['Isuzu Elf Long', 'minibus', 18, 1100000, 'Pilihan hemat untuk rombongan besar.'],
            ['Jeep Hardtop 4x4', 'jeep', 5, 650000, 'Jeep untuk jalur Ijen, Baluran, Kawah Wurung, dan Sukamade.'],
        ];

        foreach ($rows as [$name, $type, $capacity, $price, $desc]) {
            Vehicle::create([
                'name' => $name, 'slug' => Str::slug($name), 'type' => $type, 'capacity' => $capacity,
                'price_per_day' => $price, 'description' => $desc, 'is_active' => true,
            ]);
        }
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
            ['Itinerary 3 Hari di Banyuwangi: Gunung, Laut, Savana', 'Taman Nasional Baluran (Savana Bekol)', 9,
                'Contoh rute 3 hari 2 malam yang paling efisien untuk kunjungan pertama ke Banyuwangi.',
                "Hari 1: mulai dari selatan. Pagi di hutan trembesi De Djawatan, siang menyeberang ke Green Island dari Pantai Mustika, lalu sunset di Pulau Merah.\n\nHari 2: laut utara. Snorkeling di Pulau Menjangan dan Pulau Tabuhan, sorenya jeep ke Savana Bekol di Taman Nasional Baluran. Tidur lebih awal.\n\nHari 3: berangkat tengah malam ke Kawah Ijen untuk blue fire dan sunrise. Siang istirahat atau langsung pulang lewat Stasiun Ketapang.\n\nPunya waktu ekstra? Tambahkan ekstensi Bromo atau Tumpak Sewu di hari ke-4."],
            ['7 Kuliner Khas Banyuwangi yang Wajib Dicoba', 'Taman Blambangan', 5,
                'Dari sego tempong yang pedas sampai rujak soto yang unik, ini daftar kuliner wajib setelah trip.',
                "1. Sego tempong: nasi dengan sambal super pedas, lalapan, dan lauk goreng.\n2. Rujak soto: perpaduan rujak cingur dan kuah soto daging.\n3. Pecel pitik: ayam kampung bakar suwir dengan parutan kelapa khas Osing.\n4. Sego cawuk: nasi dengan kuah pindang dan parutan kelapa muda untuk sarapan.\n5. Pindang koyong: ikan pindang berkuah asam pedas.\n6. Bagiak: kue kering keras dari tepung sagu, oleh-oleh klasik.\n7. Kopi Osing: seduh langsung di Kemiren atau Gombengsari.\n\nSebagian besar bisa ditemukan di sekitar Taman Blambangan saat sore hari."],
            ['Waktu Terbaik ke Baluran, Ijen, dan Bromo', 'Gunung Bromo & Lautan Pasir', 2,
                'Musim kemarau vs musim hujan: kapan savana menguning, kapan Bromo paling cerah.',
                "Musim kemarau (Mei–Oktober) adalah waktu terbaik untuk Ijen dan Bromo karena langit cerah dan peluang sunrise sempurna lebih besar. Savana Baluran berubah kuning keemasan seperti di Afrika.\n\nMusim hujan (November–April) membuat Baluran dan Bukit Teletubbies Bromo menghijau, cocok untuk foto. Namun jalur Ijen kadang ditutup saat cuaca buruk dan laut selatan bergelombang tinggi.\n\nHindari libur panjang jika ingin suasana sepi, karena tiket kawasan Bromo lebih mahal di akhir pekan dan hari libur."],
        ];

        foreach ($articles as [$title, $destination, $daysAgo, $excerpt, $body]) {
            Article::create([
                'user_id' => $admin->id,
                'destination_id' => $destination ? $this->dest[$destination]->id : null,
                'title' => $title, 'slug' => Str::slug($title),
                'excerpt' => $excerpt, 'body' => $body,
                'published_at' => now()->subDays($daysAgo),
            ]);
        }
    }

    // ================= Pesan masuk (contoh) =================
    private function seedMessages(): void
    {
        $vehicle = Vehicle::where('type', 'minibus')->first();

        Message::create(['name' => 'Hendra Wijaya', 'phone' => '081234567001', 'subject' => 'sewa', 'vehicle_id' => $vehicle->id, 'date_needed' => today()->addDays(10), 'body' => 'Mau sewa Hiace 2 hari untuk rombongan kantor 12 orang, Ijen dan Baluran.']);
        Message::create(['name' => 'Laras Ayu', 'phone' => '081234567002', 'email' => 'laras@contoh.test', 'subject' => 'custom', 'body' => 'Kami 25 mahasiswa, mau study tour budaya Osing 2 hari. Bisa dibuatkan paket custom?']);
        Message::create(['name' => 'Tono', 'phone' => '081234567003', 'subject' => 'umum', 'body' => 'Apakah open trip Ijen tetap jalan kalau hujan?', 'read_at' => now()->subDay()]);
    }
}
