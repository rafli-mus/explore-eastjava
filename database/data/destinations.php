<?php

/*
|--------------------------------------------------------------------------
| Data destinasi wisata Kabupaten Banyuwangi (+ Bromo sebagai tambahan)
|--------------------------------------------------------------------------
| Disusun dari berbagai artikel wisata (detik, kompas, liputan6, IDN Times,
| jadesta.kemenpar, trip.com, dll). Harga tiket = tiket masuk wisatawan
| nusantara (perkiraan, bisa berubah). Koordinat = perkiraan untuk peta.
|
| Kolom:
|  name, category, kecamatan, kabupaten, ticket (Rp), hours, lat, lng,
|  hidden (true = hidden gem / wisata kecil), addon (true = luar Banyuwangi),
|  commons (kata kunci pencarian foto di Wikimedia Commons), description
*/

return [
    // ================= GUNUNG & KAWAH =================
    ['name' => 'Kawah Ijen', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Licin', 'ticket' => 5000, 'hours' => '01.00 – 12.00', 'lat' => -8.0583, 'lng' => 114.2420, 'hidden' => false,
        'commons' => 'Kawah Ijen crater lake', 'description' => 'Kawah vulkanik dengan danau asam berwarna toska terbesar di dunia dan fenomena api biru (blue fire) yang hanya bisa dilihat dini hari. Pendakian sekitar 3 km dari Paltuding, lalu menikmati sunrise di bibir kawah sambil melihat penambang belerang tradisional.'],
    ['name' => 'Pendakian Gunung Raung', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Kalibaru', 'ticket' => 20000, 'hours' => 'Registrasi 07.00 – 15.00', 'lat' => -8.1250, 'lng' => 114.0420, 'hidden' => true,
        'commons' => 'Mount Raung', 'description' => 'Gunung api aktif setinggi 3.344 mdpl dengan kaldera raksasa yang selalu berasap. Jalur via Kalibaru menawarkan hutan tropis lebat dan cocok untuk pendaki berpengalaman; wajib menggunakan pemandu lokal.'],

    // ================= PANTAI =================
    ['name' => 'Pantai Pulau Merah', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -8.5970, 'lng' => 114.0250, 'hidden' => false,
        'commons' => 'Pulau Merah Banyuwangi', 'description' => 'Pantai berpasir putih dengan bukit kecil berlapis tanah merah di tengah laut yang bisa didatangi saat air surut. Ombaknya ramah untuk peselancar pemula dan sunset-nya menjadi salah satu yang terbaik di Jawa Timur.'],
    ['name' => 'Pantai Mustika', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'ticket' => 5000, 'hours' => '24 jam', 'lat' => -8.6050, 'lng' => 114.0300, 'hidden' => true,
        'commons' => 'Pantai Mustika Banyuwangi', 'description' => 'Pantai tenang di sebelah Pulau Merah dengan deretan perahu nelayan dan warung ikan bakar. Cocok untuk bersantai dan menikmati kuliner laut segar tanpa keramaian.'],
    ['name' => 'Pantai Wedi Ireng', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'ticket' => 7500, 'hours' => '06.00 – 17.00', 'lat' => -8.6100, 'lng' => 114.0050, 'hidden' => true,
        'commons' => 'Wedi Ireng beach', 'description' => 'Pantai tersembunyi di balik bukit yang dicapai dengan perahu dari Pantai Mustika atau trekking singkat. Airnya jernih kehijauan, pasir putih halus, dan sangat sepi — surga kecil untuk snorkeling ringan.'],
    ['name' => 'Teluk Hijau (Green Bay)', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'ticket' => 7500, 'hours' => '07.00 – 16.00', 'lat' => -8.5750, 'lng' => 113.9200, 'hidden' => false,
        'commons' => 'Teluk Hijau Banyuwangi', 'description' => 'Teluk di kawasan Taman Nasional Meru Betiri dengan air laut berwarna hijau zamrud dan air terjun kecil yang jatuh langsung ke pantai. Dicapai dengan trekking hutan atau perahu dari Pantai Rajegwesi.'],
    ['name' => 'Pantai Rajegwesi', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'ticket' => 7500, 'hours' => '24 jam', 'lat' => -8.5700, 'lng' => 113.9350, 'hidden' => true,
        'commons' => 'Rajegwesi beach', 'description' => 'Teluk nelayan dengan pasir kecokelatan di gerbang Meru Betiri. Titik awal perahu menuju Teluk Hijau dan tempat yang syahdu untuk melihat aktivitas nelayan di pagi hari.'],
    ['name' => 'Pantai Sukamade (Konservasi Penyu)', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'ticket' => 15000, 'hours' => 'Malam 19.00 – 23.00 (pengamatan penyu)', 'lat' => -8.5800, 'lng' => 113.8700, 'hidden' => false,
        'commons' => 'Sukamade beach turtle', 'description' => 'Pantai pendaratan penyu hijau, belimbing, dan sisik di Meru Betiri. Malam hari pengunjung bisa melihat penyu bertelur, dan pagi harinya ikut melepas tukik ke laut bersama petugas konservasi.'],
    ['name' => 'Pantai Plengkung (G-Land)', 'category' => 'Pantai', 'kecamatan' => 'Tegaldlimo', 'ticket' => 15000, 'hours' => '07.00 – 17.00', 'lat' => -8.7250, 'lng' => 114.3500, 'hidden' => false,
        'commons' => 'G-Land Plengkung surf', 'description' => 'Ombak kidal legendaris kelas dunia di ujung Taman Nasional Alas Purwo, dijuluki "Seven Giant Waves Wonder". Menjadi tujuan peselancar internasional sejak 1970-an, terutama April – Oktober.'],
    ['name' => 'Pantai Pancur', 'category' => 'Pantai', 'kecamatan' => 'Tegaldlimo', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.7000, 'lng' => 114.3850, 'hidden' => true,
        'commons' => 'Pantai Pancur Alas Purwo', 'description' => 'Pantai di dalam Alas Purwo dengan aliran air tawar yang memancur langsung ke laut. Titik istirahat sebelum menuju G-Land, sering dikunjungi kawanan monyet dan burung merak.'],
    ['name' => 'Pantai Trianggulasi', 'category' => 'Pantai', 'kecamatan' => 'Tegaldlimo', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.6700, 'lng' => 114.3600, 'hidden' => true,
        'commons' => 'Trianggulasi beach Alas Purwo', 'description' => 'Pantai pasir putih panjang yang dibatasi hutan pantai lebat di Alas Purwo. Sepi, asri, dan menjadi lokasi favorit berkemah serta menikmati matahari terbenam.'],
    ['name' => 'Pantai Ngagelan', 'category' => 'Pantai', 'kecamatan' => 'Tegaldlimo', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.6400, 'lng' => 114.3000, 'hidden' => true,
        'commons' => 'Ngagelan beach turtle', 'description' => 'Pusat penangkaran penyu semi-alami di Alas Purwo. Pengunjung dapat belajar tentang konservasi penyu lekang dan ikut melepasliarkan tukik saat musimnya.'],
    ['name' => 'Pantai Grajagan', 'category' => 'Pantai', 'kecamatan' => 'Purwoharjo', 'ticket' => 10000, 'hours' => '06.00 – 18.00', 'lat' => -8.5900, 'lng' => 114.2300, 'hidden' => false,
        'commons' => 'Grajagan beach Banyuwangi', 'description' => 'Pelabuhan nelayan sekaligus pantai berombak besar dengan teluk yang luas. Dari sini perahu sewaan bisa mengantar ke G-Land; ada juga bukit pandang untuk melihat lekuk teluk.'],
    ['name' => 'Pantai Cemara', 'category' => 'Pantai', 'kecamatan' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '06.00 – 18.00', 'lat' => -8.2520, 'lng' => 114.3730, 'hidden' => true,
        'commons' => 'Pantai Cemara Banyuwangi', 'description' => 'Pantai berpasir hitam yang dirimbuni pohon cemara laut, hanya 15 menit dari pusat kota. Tempat penangkaran penyu kecil dan spot piknik keluarga yang teduh.'],
    ['name' => 'Pantai Boom Marina', 'category' => 'Pantai', 'kecamatan' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '06.00 – 21.00', 'lat' => -8.2260, 'lng' => 114.3840, 'hidden' => false,
        'commons' => 'Pantai Boom Banyuwangi', 'description' => 'Kawasan marina modern di jantung kota dengan dermaga kapal pesiar, jogging track, dan pemandangan Pulau Bali. Sering menjadi lokasi festival Banyuwangi dan tempat favorit menikmati senja.'],
    ['name' => 'Pantai Pulau Santen', 'category' => 'Pantai', 'kecamatan' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '06.00 – 18.00', 'lat' => -8.2290, 'lng' => 114.3800, 'hidden' => true,
        'commons' => 'Pulau Santen Banyuwangi', 'description' => 'Pantai berpasir hitam di dekat kota yang dikelola masyarakat. Ramai di sore hari dengan warung kelapa muda dan pemandangan Selat Bali.'],
    ['name' => 'Pantai Cacalan', 'category' => 'Pantai', 'kecamatan' => 'Kalipuro', 'ticket' => 5000, 'hours' => '06.00 – 18.00', 'lat' => -8.1650, 'lng' => 114.3900, 'hidden' => true,
        'commons' => 'Pantai Cacalan Banyuwangi', 'description' => 'Pantai keluarga dengan pohon peneduh, ayunan, dan area bermain anak. Dari sini terlihat kapal-kapal penyeberangan Ketapang–Gilimanuk melintas.'],
    ['name' => 'Pantai Watu Dodol', 'category' => 'Pantai', 'kecamatan' => 'Kalipuro', 'ticket' => 0, 'hours' => '24 jam', 'lat' => -8.0680, 'lng' => 114.4280, 'hidden' => false,
        'commons' => 'Watu Dodol Banyuwangi', 'description' => 'Ikon pintu masuk Banyuwangi dengan patung penari Gandrung raksasa dan batu besar di pinggir jalan. Pantai berbatu dengan panorama Bali, tempat singgah favorit wisatawan dari arah Situbondo.'],

    // ================= PULAU & BAWAH LAUT =================
    ['name' => 'Bangsring Underwater', 'category' => 'Pulau & Bawah Laut', 'kecamatan' => 'Wongsorejo', 'ticket' => 5000, 'hours' => '06.00 – 18.00', 'lat' => -7.9860, 'lng' => 114.4300, 'hidden' => false,
        'commons' => 'Bangsring underwater', 'description' => 'Kawasan konservasi terumbu karang berbasis masyarakat dengan rumah apung, kolam hiu, dan spot snorkeling langsung dari pantai. Titik keberangkatan perahu ke Pulau Tabuhan dan Menjangan.'],
    ['name' => 'Pulau Tabuhan', 'category' => 'Pulau & Bawah Laut', 'kecamatan' => 'Wongsorejo', 'ticket' => 10000, 'hours' => '07.00 – 16.00', 'lat' => -7.9550, 'lng' => 114.4590, 'hidden' => false,
        'commons' => 'Tabuhan island', 'description' => 'Pulau kecil tak berpenghuni berpasir putih di Selat Bali, dikelilingi terumbu karang yang cocok untuk snorkeling dan kitesurfing. Hanya bisa dicapai dengan perahu sekitar 20 menit dari Bangsring.'],
    ['name' => 'Snorkeling Pulau Menjangan (via Banyuwangi)', 'category' => 'Pulau & Bawah Laut', 'kecamatan' => 'Wongsorejo', 'ticket' => 25000, 'hours' => '07.00 – 15.00', 'lat' => -8.0980, 'lng' => 114.5130, 'hidden' => false,
        'commons' => 'Menjangan island snorkeling', 'description' => 'Pulau di Taman Nasional Bali Barat yang terkenal dengan dinding karang (wall) dan visibilitas air hingga 30 meter. Bisa dicapai dari pesisir Banyuwangi dalam satu hari perjalanan perahu.'],

    // ================= AIR TERJUN =================
    ['name' => 'Air Terjun Jagir', 'category' => 'Air Terjun', 'kecamatan' => 'Glagah', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.2060, 'lng' => 114.2900, 'hidden' => false,
        'commons' => 'Jagir waterfall Banyuwangi', 'description' => 'Air terjun kembar tiga dengan kolam alami yang bisa direnangi, hanya 20 menit dari kota di jalur menuju Ijen. Akses mudah dengan anak tangga dan cocok untuk keluarga.'],
    ['name' => 'Air Terjun Lider', 'category' => 'Air Terjun', 'kecamatan' => 'Songgon', 'ticket' => 10000, 'hours' => '07.00 – 16.00', 'lat' => -8.1550, 'lng' => 114.1150, 'hidden' => true,
        'commons' => 'Lider waterfall', 'description' => 'Air terjun setinggi sekitar 90 meter di kaki Gunung Raung. Perjalanan melewati perkebunan dan hutan dengan menyeberangi sungai — petualangan seru untuk pencinta alam.'],
    ['name' => 'Air Terjun Telunjuk Raung', 'category' => 'Air Terjun', 'kecamatan' => 'Songgon', 'ticket' => 10000, 'hours' => '07.00 – 17.00', 'lat' => -8.1680, 'lng' => 114.1400, 'hidden' => true,
        'commons' => 'Telunjuk Raung waterfall', 'description' => 'Air terjun yang alirannya meliuk menyerupai jari telunjuk dengan kolam renang alami di bawahnya. Dikelola warga Desa Sumberarum dengan fasilitas yang tertata.'],
    ['name' => 'Air Terjun Kembar Arum', 'category' => 'Air Terjun', 'kecamatan' => 'Songgon', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.1750, 'lng' => 114.1500, 'hidden' => true,
        'commons' => 'Songgon Banyuwangi waterfall', 'description' => 'Air terjun kembar unik yang berada di tengah hamparan sawah. Jalan menuju lokasi menyusuri pematang dengan latar Gunung Raung — sangat fotogenik di pagi hari.'],
    ['name' => 'Air Terjun Tumpak Sewa', 'category' => 'Air Terjun', 'kecamatan' => 'Songgon', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.1600, 'lng' => 114.1300, 'hidden' => true,
        'commons' => 'Raung waterfall forest Java', 'description' => 'Air terjun dua aliran yang masih alami di Desa Sumberarum. Suasananya sejuk dan sepi, cocok untuk yang mencari wisata air terjun tanpa keramaian.'],
    ['name' => 'Air Terjun Kalibendo', 'category' => 'Air Terjun', 'kecamatan' => 'Glagah', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.1900, 'lng' => 114.2800, 'hidden' => true,
        'commons' => 'Kalibendo Banyuwangi', 'description' => 'Air terjun setinggi sekitar 10 meter yang dikelilingi kebun kopi, karet, dan cengkih milik perkebunan Kalibendo. Bisa dipadukan dengan tur perkebunan dan pengolahan kopi.'],
    ['name' => 'Air Terjun Antogan', 'category' => 'Air Terjun', 'kecamatan' => 'Kabat', 'ticket' => 5000, 'hours' => '09.00 – 17.00', 'lat' => -8.2650, 'lng' => 114.3100, 'hidden' => true,
        'commons' => 'Antogan waterfall', 'description' => 'Air terjun kecil berundak di Dusun Krajan, Bunder, dengan aliran jernih dan kolam dangkal. Wisata murah meriah yang ramai dikunjungi warga lokal di akhir pekan.'],
    ['name' => 'Air Terjun Selogiri', 'category' => 'Air Terjun', 'kecamatan' => 'Kalipuro', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.1170, 'lng' => 114.3520, 'hidden' => true,
        'commons' => 'Selogiri waterfall Banyuwangi', 'description' => 'Air terjun di tengah perkebunan kopi Ketapang dengan tebing batu dan kolam alami. Dekat dari Pelabuhan Ketapang sehingga cocok untuk wisata singkat.'],
    ['name' => 'Air Terjun Kembar Legomoro', 'category' => 'Air Terjun', 'kecamatan' => 'Kalibaru', 'ticket' => 5000, 'hours' => '07.00 – 16.00', 'lat' => -8.2700, 'lng' => 113.9900, 'hidden' => true,
        'commons' => 'Kalibaru Banyuwangi waterfall', 'description' => 'Air terjun kembar tersembunyi di kawasan perkebunan Kalibaru yang berhawa sejuk. Jalur trekking melewati kebun kakao dan kopi peninggalan era kolonial.'],

    // ================= HUTAN & TAMAN NASIONAL =================
    ['name' => 'Taman Nasional Alas Purwo', 'category' => 'Hutan & Taman Nasional', 'kecamatan' => 'Tegaldlimo', 'ticket' => 15000, 'hours' => '07.00 – 17.00', 'lat' => -8.6500, 'lng' => 114.3700, 'hidden' => false,
        'commons' => 'Alas Purwo National Park', 'description' => 'Hutan tertua di Pulau Jawa yang menjadi rumah banteng, rusa, merak hijau, dan macan tutul. Terdapat gua-gua bersejarah, pura, pantai liar, hingga savana Sadengan.'],
    ['name' => 'Savana Sadengan', 'category' => 'Hutan & Taman Nasional', 'kecamatan' => 'Tegaldlimo', 'ticket' => 5000, 'hours' => '06.00 – 17.00', 'lat' => -8.6600, 'lng' => 114.3750, 'hidden' => true,
        'commons' => 'Sadengan Alas Purwo banteng', 'description' => 'Padang rumput luas di Alas Purwo dengan menara pandang untuk mengamati banteng, rusa, dan merak liar. Waktu terbaik pagi atau sore saat satwa keluar mencari makan.'],
    ['name' => 'Taman Nasional Meru Betiri', 'category' => 'Hutan & Taman Nasional', 'kecamatan' => 'Pesanggaran', 'ticket' => 15000, 'hours' => '07.00 – 17.00', 'lat' => -8.5200, 'lng' => 113.8800, 'hidden' => false,
        'commons' => 'Meru Betiri National Park', 'description' => 'Hutan hujan dataran rendah yang membentang sampai pantai selatan, habitat bunga Rafflesia zollingeriana dan berbagai satwa langka. Mencakup Teluk Hijau, Rajegwesi, dan Sukamade.'],
    ['name' => 'De Djawatan', 'category' => 'Hutan & Taman Nasional', 'kecamatan' => 'Cluring', 'ticket' => 6000, 'hours' => '08.00 – 17.00', 'lat' => -8.4270, 'lng' => 114.2330, 'hidden' => false,
        'commons' => 'Djawatan Benculuk trembesi', 'description' => 'Hutan trembesi berusia ratusan tahun dengan dahan menjuntai dan tumbuhan paku yang menempel, sering dijuluki "hutan Lord of the Rings". Bekas tempat penimbunan kayu Perhutani yang kini jadi spot foto populer.'],
    ['name' => 'Rowo Bayu', 'category' => 'Hutan & Taman Nasional', 'kecamatan' => 'Songgon', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.1950, 'lng' => 114.1900, 'hidden' => true,
        'commons' => 'Rowo Bayu Banyuwangi', 'description' => 'Danau kecil di tengah hutan pinus di lereng Raung dengan petilasan Prabu Tawang Alun dan monumen Puputan Bayu. Udaranya sejuk dan tenang, cocok untuk wisata sejarah sekaligus alam.'],
    ['name' => 'Waduk Bajulmati', 'category' => 'Hutan & Taman Nasional', 'kecamatan' => 'Wongsorejo', 'ticket' => 5000, 'hours' => '06.00 – 17.00', 'lat' => -7.9000, 'lng' => 114.3800, 'hidden' => true,
        'commons' => 'Bajulmati dam', 'description' => 'Bendungan di perbatasan Banyuwangi – Situbondo dengan latar perbukitan savana dan Gunung Baluran. Tempat singgah yang menenangkan untuk melihat sunset.'],

    // ================= BUDAYA & DESA WISATA =================
    ['name' => 'Desa Adat Osing Kemiren', 'category' => 'Budaya & Desa Wisata', 'kecamatan' => 'Glagah', 'ticket' => 0, 'hours' => '08.00 – 21.00', 'lat' => -8.2050, 'lng' => 114.3200, 'hidden' => false,
        'commons' => 'Kemiren Osing village', 'description' => 'Desa adat suku Osing, penduduk asli Banyuwangi, dengan rumah tradisional, tari Gandrung, dan tradisi Tumpeng Sewu. Wisatawan bisa mencicipi pecel pitik dan kopi Osing di rumah warga.'],
    ['name' => 'Desa Wisata Tamansari', 'category' => 'Budaya & Desa Wisata', 'kecamatan' => 'Licin', 'ticket' => 0, 'hours' => '08.00 – 17.00', 'lat' => -8.1300, 'lng' => 114.2550, 'hidden' => true,
        'commons' => 'Licin Banyuwangi village', 'description' => 'Desa wisata di jalur utama menuju Ijen yang menawarkan homestay warga, edukasi penambang belerang, kebun kopi, dan pertunjukan seni. Salah satu desa wisata terbaik nasional.'],
    ['name' => 'Taman Gandrung Terakota', 'category' => 'Budaya & Desa Wisata', 'kecamatan' => 'Licin', 'ticket' => 100000, 'hours' => 'Selasa – Minggu, 09.00 – 15.00', 'lat' => -8.1200, 'lng' => 114.2500, 'hidden' => false,
        'commons' => 'Gandrung Terakota', 'description' => 'Ratusan patung terakota penari Gandrung yang tersebar di tengah sawah berteras di kaki Ijen. Tiket sudah termasuk menonton pertunjukan tari Gandrung secara langsung.'],
    ['name' => 'Kampung Batik Gajah Oling Temenggungan', 'category' => 'Budaya & Desa Wisata', 'kecamatan' => 'Banyuwangi', 'ticket' => 0, 'hours' => '08.00 – 16.00', 'lat' => -8.2100, 'lng' => 114.3700, 'hidden' => true,
        'commons' => 'Batik Gajah Oling', 'description' => 'Kampung perajin batik khas Banyuwangi bermotif Gajah Oling. Pengunjung bisa melihat proses membatik, belajar mencanting, dan membeli kain langsung dari perajin.'],
    ['name' => 'Kampung Kopi Gombengsari', 'category' => 'Agrowisata & Kopi', 'kecamatan' => 'Kalipuro', 'ticket' => 15000, 'hours' => '08.00 – 17.00', 'lat' => -8.1450, 'lng' => 114.3300, 'hidden' => true,
        'commons' => 'Coffee plantation Banyuwangi', 'description' => 'Desa wisata kopi di lereng bukit Kalipuro. Tur edukasi dari memetik, menyangrai, hingga menyeduh kopi robusta khas Gombengsari, plus edukasi peternakan kambing etawa.'],
    ['name' => 'Agrowisata Kaliklatak', 'category' => 'Agrowisata & Kopi', 'kecamatan' => 'Kalipuro', 'ticket' => 10000, 'hours' => '08.00 – 16.00', 'lat' => -8.1550, 'lng' => 114.3200, 'hidden' => true,
        'commons' => 'Kaliklatak plantation', 'description' => 'Perkebunan bersejarah sejak era kolonial yang menanam kopi, kakao, karet, dan buah tropis. Tur keliling kebun dengan pemandu dan mencicipi hasil olahan langsung dari pabriknya.'],

    // ================= RELIGI & SEJARAH =================
    ['name' => 'Pura Agung Blambangan', 'category' => 'Religi & Sejarah', 'kecamatan' => 'Muncar', 'ticket' => 0, 'hours' => '08.00 – 17.00', 'lat' => -8.4300, 'lng' => 114.3300, 'hidden' => true,
        'commons' => 'Pura Agung Blambangan', 'description' => 'Pura bersejarah di bekas pusat Kerajaan Blambangan, tempat upacara besar umat Hindu Banyuwangi. Arsitekturnya megah dan terbuka untuk wisatawan yang berpakaian sopan.'],
    ['name' => 'Situs Umpak Songo', 'category' => 'Religi & Sejarah', 'kecamatan' => 'Muncar', 'ticket' => 0, 'hours' => '08.00 – 17.00', 'lat' => -8.4250, 'lng' => 114.3350, 'hidden' => true,
        'commons' => 'Umpak Songo Muncar', 'description' => 'Situs berupa sembilan umpak batu peninggalan Kerajaan Blambangan yang diyakini sebagai fondasi bangunan istana. Cocok bagi pencinta sejarah dan budaya Jawa timur.'],
    ['name' => 'Museum Blambangan', 'category' => 'Religi & Sejarah', 'kecamatan' => 'Banyuwangi', 'ticket' => 0, 'hours' => 'Senin – Jumat, 08.00 – 15.00', 'lat' => -8.2140, 'lng' => 114.3720, 'hidden' => true,
        'commons' => 'Museum Blambangan Banyuwangi', 'description' => 'Museum daerah yang menyimpan arca, keris, kain batik kuno, dan sejarah perjalanan Kerajaan Blambangan hingga Banyuwangi modern. Gratis dan berada di pusat kota.'],
    ['name' => 'Masjid Agung Baiturrahman', 'category' => 'Religi & Sejarah', 'kecamatan' => 'Banyuwangi', 'ticket' => 0, 'hours' => '24 jam', 'lat' => -8.2140, 'lng' => 114.3740, 'hidden' => false,
        'commons' => 'Masjid Agung Baiturrahman Banyuwangi', 'description' => 'Masjid agung bersejarah yang berdiri sejak 1773 di sisi Taman Sritanjung. Arsitekturnya memadukan gaya Timur Tengah dan lokal, menjadi ikon religi kota Banyuwangi.'],
    ['name' => 'Klenteng Hoo Tong Bio', 'category' => 'Religi & Sejarah', 'kecamatan' => 'Banyuwangi', 'ticket' => 0, 'hours' => '07.00 – 20.00', 'lat' => -8.2080, 'lng' => 114.3790, 'hidden' => true,
        'commons' => 'Hoo Tong Bio Banyuwangi', 'description' => 'Klenteng tua yang dibangun sekitar tahun 1784 dan menjadi salah satu klenteng tertua di Jawa Timur. Ornamen naga dan altar kayunya masih terawat dengan baik.'],

    // ================= KOTA & REKREASI =================
    ['name' => 'Taman Blambangan', 'category' => 'Kota & Rekreasi', 'kecamatan' => 'Banyuwangi', 'ticket' => 0, 'hours' => '24 jam', 'lat' => -8.2130, 'lng' => 114.3730, 'hidden' => false,
        'commons' => 'Taman Blambangan Banyuwangi', 'description' => 'Ruang terbuka hijau di pusat kota yang menjadi panggung festival dan kegiatan warga. Sore hari ramai dengan pedagang kuliner khas seperti rujak soto dan sego tempong.'],
    ['name' => 'Pelabuhan Ikan Muncar', 'category' => 'Kota & Rekreasi', 'kecamatan' => 'Muncar', 'ticket' => 0, 'hours' => '04.00 – 12.00', 'lat' => -8.4370, 'lng' => 114.3400, 'hidden' => true,
        'commons' => 'Muncar fishing port', 'description' => 'Salah satu pelabuhan perikanan terbesar di Indonesia dengan ratusan perahu warna-warni. Datang subuh untuk melihat lelang ikan dan sarapan ikan bakar segar.'],

    // ================= TAMBAHAN: BROMO (luar Banyuwangi) =================
    ['name' => 'Gunung Bromo & Lautan Pasir', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Sukapura', 'kabupaten' => 'Probolinggo', 'ticket' => 54000, 'hours' => '24 jam (sunrise 04.00 – 06.00)', 'lat' => -7.9425, 'lng' => 112.9530, 'hidden' => false, 'addon' => true,
        'commons' => 'Mount Bromo crater', 'description' => 'Gunung api ikonik di tengah kaldera Tengger dengan lautan pasir seluas 10 km². Naik ke bibir kawah lewat 250 anak tangga dan rasakan suasana sakral masyarakat Tengger. Tiket weekday; akhir pekan Rp79.000.'],
    ['name' => 'Penanjakan 1 (Sunrise Point)', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Tosari', 'kabupaten' => 'Pasuruan', 'ticket' => 0, 'hours' => '03.00 – 07.00', 'lat' => -7.9020, 'lng' => 112.9660, 'hidden' => false, 'addon' => true,
        'commons' => 'Bromo sunrise Penanjakan', 'description' => 'Titik pandang tertinggi untuk melihat matahari terbit di belakang Gunung Bromo, Batok, dan Semeru. Sudah termasuk tiket kawasan Bromo; dicapai dengan jeep 4x4 dini hari.'],
    ['name' => 'Bukit Teletubbies Bromo', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Sukapura', 'kabupaten' => 'Probolinggo', 'ticket' => 0, 'hours' => '06.00 – 17.00', 'lat' => -7.9600, 'lng' => 112.9300, 'hidden' => false, 'addon' => true,
        'commons' => 'Savanna Bromo Tengger', 'description' => 'Padang savana hijau berbukit di sisi selatan kaldera Tengger. Paling indah setelah musim hujan saat rumput dan bunga liar menghijau.'],
    ['name' => 'Pasir Berbisik', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Sukapura', 'kabupaten' => 'Probolinggo', 'ticket' => 0, 'hours' => '06.00 – 17.00', 'lat' => -7.9550, 'lng' => 112.9500, 'hidden' => false, 'addon' => true,
        'commons' => 'Bromo sand sea jeep', 'description' => 'Hamparan lautan pasir vulkanik yang berdesir saat tertiup angin, dipopulerkan film berjudul sama. Spot foto dengan jeep dan latar Gunung Batok.'],

    // ================= SEKITAR BANYUWANGI (paling sering digabung di paket lokal) =================
    ['name' => 'Taman Nasional Baluran (Savana Bekol)', 'category' => 'Hutan & Taman Nasional', 'kecamatan' => 'Banyuputih', 'kabupaten' => 'Situbondo', 'ticket' => 20000, 'hours' => '07.30 – 16.00', 'lat' => -7.8460, 'lng' => 114.3730, 'hidden' => false,
        'commons' => 'Bekol savanna Baluran', 'description' => 'Dijuluki "Africa van Java": savana luas dengan latar Gunung Baluran, tempat kawanan banteng, rusa, dan merak berkeliaran. Hanya ±1 jam dari kota Banyuwangi, biasanya dijelajahi dengan jeep.'],
    ['name' => 'Pantai Bama', 'category' => 'Pantai', 'kecamatan' => 'Banyuputih', 'kabupaten' => 'Situbondo', 'ticket' => 0, 'hours' => '07.30 – 16.00', 'lat' => -7.8440, 'lng' => 114.4590, 'hidden' => false,
        'commons' => 'Bama beach Baluran', 'description' => 'Pantai berpasir putih di ujung timur Taman Nasional Baluran dengan hutan mangrove dan kawanan monyet ekor panjang. Bisa snorkeling dan kayak di perairan yang tenang.'],
    ['name' => 'Kawah Wurung', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Sempol', 'kabupaten' => 'Bondowoso', 'ticket' => 10000, 'hours' => '05.00 – 17.00', 'lat' => -7.9930, 'lng' => 114.1610, 'hidden' => true,
        'commons' => 'Kawah Wurung', 'description' => 'Kaldera "gagal" yang kini berupa bukit-bukit savana hijau di dataran tinggi Ijen. Spot sunrise favorit yang sering digabung dengan pendakian Ijen atau Baluran.'],
    ['name' => 'Pulau Hijau (Green Island)', 'category' => 'Pulau & Bawah Laut', 'kecamatan' => 'Pesanggaran', 'ticket' => 10000, 'hours' => '07.00 – 16.00', 'lat' => -8.5980, 'lng' => 114.0280, 'hidden' => true,
        'commons' => 'Pantai Mustika Banyuwangi', 'description' => 'Pulau kecil berbukit hijau di depan Pantai Mustika, dicapai dengan perahu nelayan. Sekitarnya ada spot batu "Spot T" dan semburan ombak "water blow" yang fotogenik.'],
    ['name' => 'Pendopo Sabha Swagata Blambangan', 'category' => 'Religi & Sejarah', 'kecamatan' => 'Banyuwangi', 'ticket' => 0, 'hours' => '08.00 – 16.00', 'lat' => -8.2155, 'lng' => 114.3700, 'hidden' => true,
        'commons' => 'Pendopo Banyuwangi', 'description' => 'Rumah dinas bupati bergaya Osing dengan atap rumput hijau (green roof) yang terbuka untuk wisatawan. Sering jadi titik akhir city tour sebelum belanja oleh-oleh.'],

    // ================= TAMBAHAN: Arah Bromo/Lumajang (luar Banyuwangi, lewat add-on) =================
    ['name' => 'Air Terjun Tumpak Sewu', 'category' => 'Air Terjun', 'kecamatan' => 'Pronojiwo', 'kabupaten' => 'Lumajang', 'ticket' => 20000, 'hours' => '06.00 – 16.00', 'lat' => -8.2310, 'lng' => 112.9180, 'hidden' => false, 'addon' => true,
        'commons' => 'Tumpak Sewu waterfall', 'description' => 'Air terjun tirai setinggi ±120 m berbentuk setengah lingkaran dengan latar Gunung Semeru. Turun ke dasar lembah butuh fisik prima dan alas kaki yang baik.'],
    ['name' => 'Air Terjun Madakaripura', 'category' => 'Air Terjun', 'kecamatan' => 'Lumbang', 'kabupaten' => 'Probolinggo', 'ticket' => 15000, 'hours' => '07.00 – 16.00', 'lat' => -7.8550, 'lng' => 113.0060, 'hidden' => false, 'addon' => true,
        'commons' => 'Madakaripura waterfall', 'description' => 'Air terjun di celah tebing yang menurut legenda menjadi tempat pertapaan Mahapatih Gajah Mada. Biasa dikunjungi setelah sunrise Bromo.'],
];
