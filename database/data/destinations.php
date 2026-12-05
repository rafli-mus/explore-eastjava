<?php

/*
|--------------------------------------------------------------------------
| Data destinasi WISATA ALAM Jawa Timur
|--------------------------------------------------------------------------
| Hanya wisata alam (gunung, danau, air terjun, pantai, pulau, savana, goa).
| Hanya destinasi yang punya foto asli berlisensi bebas (Wikimedia Commons)
| yang sudah dicek sesuai lokasinya.
|
| Harga tiket = perkiraan tiket wisatawan nusantara, bisa berubah.
| Koordinat = perkiraan untuk peta.
|
| Kolom:
|  name, category, kecamatan, kabupaten, ticket (Rp), hours, lat, lng,
|  hidden (true = hidden gem), commons (kata kunci foto), description
*/

return [
    // ================= GUNUNG & KAWAH =================
    ['name' => 'Gunung Bromo & Lautan Pasir', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Sukapura', 'kabupaten' => 'Probolinggo', 'ticket' => 29000, 'hours' => '24 jam (sunrise ±05.15)', 'lat' => -7.9425, 'lng' => 112.9530, 'hidden' => false,
        'commons' => 'Mount Bromo', 'description' => 'Gunung api aktif di tengah kaldera Tengger yang dikelilingi lautan pasir seluas ±10 km². Naik ±250 anak tangga ke bibir kawah untuk melihat asap belerang dari dekat. Akses dengan jeep 4x4 dari Cemoro Lawang atau Wonokitri.'],
    ['name' => 'Penanjakan 1 (Sunrise Point)', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Tosari', 'kabupaten' => 'Pasuruan', 'ticket' => 0, 'hours' => '03.00 – 07.00 (sunrise)', 'lat' => -7.9010, 'lng' => 112.9610, 'hidden' => false,
        'commons' => 'Penanjakan sunrise Bromo', 'description' => 'Titik pandang paling terkenal untuk sunrise Bromo: dari ketinggian ±2.700 mdpl terlihat Bromo, Batok, dan Semeru yang mengepulkan asap di belakangnya. Tiba sebelum pukul 04.00 agar dapat tempat.'],
    ['name' => 'Kawah Ijen', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Licin', 'kabupaten' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '01.00 – 12.00', 'lat' => -8.0583, 'lng' => 114.2420, 'hidden' => false,
        'commons' => 'Kawah Ijen crater lake', 'description' => 'Kawah vulkanik dengan danau asam berwarna toska terbesar di dunia dan fenomena api biru (blue fire) yang hanya terlihat dini hari. Pendakian ±3 km dari Paltuding; wajib surat sehat dan masker gas.'],
    ['name' => 'Kawah Wurung', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Sempol', 'kabupaten' => 'Bondowoso', 'ticket' => 10000, 'hours' => '06.00 – 17.00', 'lat' => -7.9960, 'lng' => 114.1050, 'hidden' => true,
        'commons' => 'Kawah Wurung', 'description' => 'Kawah purba yang tidak jadi meletus ("wurung"), kini berupa cekungan luas berselimut rumput hijau dan bukit-bukit landai. Sering disebut "Teletubbies"-nya Ijen, cantik saat sore.'],
    ['name' => 'Pendakian Gunung Raung', 'category' => 'Gunung & Kawah', 'kecamatan' => 'Kalibaru', 'kabupaten' => 'Banyuwangi', 'ticket' => 20000, 'hours' => 'Registrasi 07.00 – 15.00', 'lat' => -8.1250, 'lng' => 114.0420, 'hidden' => true,
        'commons' => 'Mount Raung', 'description' => 'Gunung api aktif setinggi 3.344 mdpl dengan kaldera raksasa yang selalu berasap. Jalur teknis untuk pendaki berpengalaman; wajib pemandu lokal dan perlengkapan panjat.'],

    // ================= DANAU & TELAGA =================
    ['name' => 'Ranu Kumbolo', 'category' => 'Danau & Telaga', 'kecamatan' => 'Senduro', 'kabupaten' => 'Lumajang', 'ticket' => 20000, 'hours' => 'Sesuai kuota pendakian online', 'lat' => -8.0466, 'lng' => 112.9220, 'hidden' => false,
        'commons' => 'Ranu Kumbolo', 'description' => 'Danau di ketinggian ±2.400 mdpl di jalur pendakian Semeru, dicapai trekking ±4–5 jam dari Ranu Pani. Spot berkemah dengan sunrise di celah dua bukit. Pendakian wajib booking online dan bisa ditutup saat cuaca buruk.'],
    ['name' => 'Ranu Pani', 'category' => 'Danau & Telaga', 'kecamatan' => 'Senduro', 'kabupaten' => 'Lumajang', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -8.0185, 'lng' => 112.9455, 'hidden' => true,
        'commons' => 'Ranu Pani', 'description' => 'Desa tertinggi di kaki Semeru dengan danau tenang dikelilingi ladang sayur. Titik awal pendakian ke Ranu Kumbolo dan tempat menginap sebelum trekking.'],
    ['name' => 'Telaga Sarangan', 'category' => 'Danau & Telaga', 'kecamatan' => 'Plaosan', 'kabupaten' => 'Magetan', 'ticket' => 20000, 'hours' => '24 jam', 'lat' => -7.6760, 'lng' => 111.2210, 'hidden' => false,
        'commons' => 'Telaga Sarangan', 'description' => 'Danau alami di lereng Gunung Lawu (±1.200 mdpl) berudara sejuk. Bisa naik speedboat keliling telaga, berkuda, atau sekadar menikmati sate kelinci di tepiannya.'],
    ['name' => 'Telaga Ngebel', 'category' => 'Danau & Telaga', 'kecamatan' => 'Ngebel', 'kabupaten' => 'Ponorogo', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -7.7980, 'lng' => 111.6230, 'hidden' => true,
        'commons' => 'Telaga Ngebel', 'description' => 'Telaga luas di kaki Gunung Wilis yang dikelilingi bukit hijau. Jalan lingkar ±5 km cocok untuk bersepeda atau berkendara santai menikmati kabut pagi.'],

    // ================= AIR TERJUN =================
    ['name' => 'Air Terjun Tumpak Sewu', 'category' => 'Air Terjun', 'kecamatan' => 'Pronojiwo', 'kabupaten' => 'Lumajang', 'ticket' => 20000, 'hours' => '07.00 – 16.00', 'lat' => -8.2310, 'lng' => 112.9180, 'hidden' => false,
        'commons' => 'Tumpak Sewu waterfall', 'description' => 'Air terjun tirai setinggi ±120 m dengan ratusan aliran yang jatuh melingkar, berlatar Semeru. Bisa dilihat dari panorama atas atau turun ke dasar (jalur curam, licin, wajib alas kaki kuat).'],
    ['name' => 'Goa Tetes', 'category' => 'Air Terjun', 'kecamatan' => 'Pronojiwo', 'kabupaten' => 'Lumajang', 'ticket' => 10000, 'hours' => '07.00 – 16.00', 'lat' => -8.2345, 'lng' => 112.9215, 'hidden' => true,
        'commons' => 'Goa Tetes Lumajang', 'description' => 'Goa kapur dengan air yang menetes dari dinding berlumut dan kolam-kolam kecil, satu jalur dengan Tumpak Sewu. Siapkan pakaian ganti karena akan basah.'],
    ['name' => 'Air Terjun Kapas Biru', 'category' => 'Air Terjun', 'kecamatan' => 'Pronojiwo', 'kabupaten' => 'Lumajang', 'ticket' => 10000, 'hours' => '07.00 – 16.00', 'lat' => -8.1950, 'lng' => 112.9630, 'hidden' => true,
        'commons' => 'Kapas Biru waterfall', 'description' => 'Air terjun tersembunyi setinggi ±64 m di tengah hutan Lumajang. Trekking ±1 jam melewati sungai dan jembatan bambu; airnya terlihat seperti kapas putih saat jatuh.'],
    ['name' => 'Air Terjun Madakaripura', 'category' => 'Air Terjun', 'kecamatan' => 'Lumbang', 'kabupaten' => 'Probolinggo', 'ticket' => 15000, 'hours' => '07.00 – 16.00', 'lat' => -7.8540, 'lng' => 113.0090, 'hidden' => false,
        'commons' => 'Madakaripura Waterfall', 'description' => 'Air terjun di ceruk tebing tinggi yang berbentuk tabung, dipercaya sebagai tempat pertapaan Mahapatih Gajah Mada. Akan basah kuyup oleh tirai air, sewa jas hujan di pintu masuk.'],
    ['name' => 'Coban Rondo', 'category' => 'Air Terjun', 'kecamatan' => 'Pujon', 'kabupaten' => 'Malang', 'ticket' => 35000, 'hours' => '08.00 – 16.00', 'lat' => -7.8845, 'lng' => 112.4770, 'hidden' => false,
        'commons' => 'Coban Rondo', 'description' => 'Air terjun setinggi ±84 m di hutan pinus lereng Gunung Kawi. Kawasannya lengkap: labirin, camping ground, dan jalur sepeda. Cocok untuk keluarga.'],
    ['name' => 'Coban Pelangi', 'category' => 'Air Terjun', 'kecamatan' => 'Poncokusumo', 'kabupaten' => 'Malang', 'ticket' => 15000, 'hours' => '07.00 – 16.00', 'lat' => -8.0200, 'lng' => 112.8100, 'hidden' => false,
        'commons' => 'Coban Pelangi Waterfall', 'description' => 'Air terjun ±110 m di jalur menuju Bromo dari Malang. Saat matahari pagi menyinari percikannya sering muncul pelangi, sesuai namanya.'],
    ['name' => 'Air Terjun Sedudo', 'category' => 'Air Terjun', 'kecamatan' => 'Sawahan', 'kabupaten' => 'Nganjuk', 'ticket' => 15000, 'hours' => '07.00 – 17.00', 'lat' => -7.7290, 'lng' => 111.7680, 'hidden' => true,
        'commons' => 'Sedudo waterfall', 'description' => 'Air terjun tertinggi di Nganjuk (±105 m) di lereng Gunung Wilis dengan udara sejuk. Jalan aksesnya mulus dan berkelok di antara kebun.'],
    ['name' => 'Air Terjun Jagir', 'category' => 'Air Terjun', 'kecamatan' => 'Glagah', 'kabupaten' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.1990, 'lng' => 114.2810, 'hidden' => false,
        'commons' => 'Air Terjun Jagir Banyuwangi', 'description' => 'Air terjun kembar di jalur menuju Ijen, hanya ±30 menit dari kota Banyuwangi. Akses mudah dan cocok mampir setelah turun dari Ijen.'],
    ['name' => 'Air Terjun Telunjuk Raung', 'category' => 'Air Terjun', 'kecamatan' => 'Songgon', 'kabupaten' => 'Banyuwangi', 'ticket' => 10000, 'hours' => '07.00 – 16.00', 'lat' => -8.1740, 'lng' => 114.1450, 'hidden' => true,
        'commons' => 'Telunjuk Raung', 'description' => 'Air terjun di lereng Gunung Raung dengan kolam alami yang jernih. Treknya menyusuri sungai dan hutan, masih jarang dikunjungi.'],

    // ================= PANTAI =================
    ['name' => 'Pantai Pulau Merah', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'kabupaten' => 'Banyuwangi', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -8.5970, 'lng' => 114.0250, 'hidden' => false,
        'commons' => 'Pulau Merah Banyuwangi', 'description' => 'Pantai pasir putih dengan bukit kecil berlapis tanah merah di tengah laut yang bisa didatangi saat surut. Ombaknya ramah untuk peselancar pemula dan sunset-nya terkenal indah.'],
    ['name' => 'Teluk Hijau (Green Bay)', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'kabupaten' => 'Banyuwangi', 'ticket' => 7500, 'hours' => '07.00 – 16.00', 'lat' => -8.5750, 'lng' => 113.9200, 'hidden' => false,
        'commons' => 'Teluk Hijau Banyuwangi', 'description' => 'Teluk di Taman Nasional Meru Betiri dengan air kehijauan dan air terjun kecil yang jatuh ke pantai. Dicapai dengan trekking hutan atau perahu dari Rajegwesi.'],
    ['name' => 'Pantai Wedi Ireng', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'kabupaten' => 'Banyuwangi', 'ticket' => 7500, 'hours' => '06.00 – 17.00', 'lat' => -8.6100, 'lng' => 114.0050, 'hidden' => true,
        'commons' => 'Wedi Ireng beach', 'description' => 'Pantai tersembunyi di balik bukit dekat Pulau Merah, dicapai dengan perahu atau trekking singkat. Sepi, airnya jernih, ombak memecah di karang.'],
    ['name' => 'Pantai Rajegwesi', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'kabupaten' => 'Banyuwangi', 'ticket' => 7500, 'hours' => '24 jam', 'lat' => -8.5700, 'lng' => 113.9350, 'hidden' => true,
        'commons' => 'Rajegwesi beach', 'description' => 'Teluk nelayan di gerbang Meru Betiri dengan pohon-pohon tua di tepi pantai. Titik awal perahu menuju Teluk Hijau.'],
    ['name' => 'Pantai Sukamade (Konservasi Penyu)', 'category' => 'Pantai', 'kecamatan' => 'Pesanggaran', 'kabupaten' => 'Banyuwangi', 'ticket' => 15000, 'hours' => 'Malam 19.00 – 23.00 (pengamatan penyu)', 'lat' => -8.5800, 'lng' => 113.8700, 'hidden' => false,
        'commons' => 'Sukamade beach turtle', 'description' => 'Pantai pendaratan penyu hijau di Meru Betiri. Malam hari bisa melihat penyu bertelur bersama petugas, pagi harinya ikut melepas tukik ke laut.'],
    ['name' => 'Pantai Plengkung (G-Land)', 'category' => 'Pantai', 'kecamatan' => 'Tegaldlimo', 'kabupaten' => 'Banyuwangi', 'ticket' => 15000, 'hours' => '07.00 – 17.00', 'lat' => -8.7250, 'lng' => 114.3500, 'hidden' => false,
        'commons' => 'G-Land Plengkung surf', 'description' => 'Ombak kidal kelas dunia di ujung Taman Nasional Alas Purwo, tujuan peselancar internasional sejak 1970-an, terutama April – Oktober.'],
    ['name' => 'Pantai Trianggulasi', 'category' => 'Pantai', 'kecamatan' => 'Tegaldlimo', 'kabupaten' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.6700, 'lng' => 114.3600, 'hidden' => true,
        'commons' => 'Pantai Trianggulasi', 'description' => 'Pantai pasir putih panjang berbatas hutan pantai lebat di Alas Purwo. Sepi dan asri, favorit untuk menikmati matahari terbenam.'],
    ['name' => 'Pantai Ngagelan', 'category' => 'Pantai', 'kecamatan' => 'Tegaldlimo', 'kabupaten' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.6400, 'lng' => 114.3000, 'hidden' => true,
        'commons' => 'Ngagelan beach', 'description' => 'Pantai panjang di Alas Purwo yang menjadi lokasi penangkaran penyu semi-alami. Senjanya berwarna jingga kemerahan di atas pasir basah.'],
    ['name' => 'Pantai Watu Dodol', 'category' => 'Pantai', 'kecamatan' => 'Kalipuro', 'kabupaten' => 'Banyuwangi', 'ticket' => 0, 'hours' => '24 jam', 'lat' => -8.0680, 'lng' => 114.4280, 'hidden' => false,
        'commons' => 'Watu Dodol Banyuwangi', 'description' => 'Pantai berbatu di pinggir jalan dengan perahu nelayan warna-warni dan panorama Pulau Bali di seberang Selat Bali.'],
    ['name' => 'Pantai Bama', 'category' => 'Pantai', 'kecamatan' => 'Banyuputih', 'kabupaten' => 'Situbondo', 'ticket' => 0, 'hours' => '07.30 – 16.00', 'lat' => -7.8460, 'lng' => 114.4590, 'hidden' => false,
        'commons' => 'Pantai Bama Baluran', 'description' => 'Pantai tenang di dalam Taman Nasional Baluran dengan hutan mangrove dan kawanan monyet ekor panjang. Bisa snorkeling ringan dan kano (tiket masuk sudah termasuk tiket Baluran).'],
    ['name' => 'Pantai Pasir Putih Situbondo', 'category' => 'Pantai', 'kecamatan' => 'Bungatan', 'kabupaten' => 'Situbondo', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -7.6960, 'lng' => 113.8200, 'hidden' => false,
        'commons' => 'Pasir Putih Situbondo', 'description' => 'Pantai klasik di jalur Surabaya–Banyuwangi dengan laut tenang, perahu kaca untuk melihat karang, dan deretan warung ikan bakar.'],
    ['name' => 'Pantai Papuma', 'category' => 'Pantai', 'kecamatan' => 'Wuluhan', 'kabupaten' => 'Jember', 'ticket' => 15000, 'hours' => '24 jam', 'lat' => -8.4330, 'lng' => 113.5530, 'hidden' => false,
        'commons' => 'Tanjung Papuma', 'description' => 'Tanjung Papuma: pasir putih dengan batu-batu karang besar yang menjulang dari laut. Naik ke Bukit Sitihinggil untuk melihat lekuk pantai dari atas.'],
    ['name' => 'Pantai Balekambang', 'category' => 'Pantai', 'kecamatan' => 'Bantur', 'kabupaten' => 'Malang', 'ticket' => 15000, 'hours' => '24 jam', 'lat' => -8.4030, 'lng' => 112.5340, 'hidden' => false,
        'commons' => 'Pantai Balekambang', 'description' => 'Pantai selatan Malang yang ikonik dengan pura di atas pulau karang yang terhubung jembatan panjang. Ombak besar, tidak untuk berenang jauh.'],
    ['name' => 'Pantai Tiga Warna', 'category' => 'Pantai', 'kecamatan' => 'Sumbermanjing Wetan', 'kabupaten' => 'Malang', 'ticket' => 10000, 'hours' => '07.00 – 15.00 (kuota & wajib pemandu)', 'lat' => -8.4430, 'lng' => 112.6810, 'hidden' => true,
        'commons' => 'Pantai Tiga Warna', 'description' => 'Kawasan konservasi dengan air laut berwarna hijau, biru, dan bening dalam satu teluk. Kunjungan dibatasi kuota, wajib reservasi dan didampingi pemandu snorkeling.'],
    ['name' => 'Pantai Goa Cina', 'category' => 'Pantai', 'kecamatan' => 'Sumbermanjing Wetan', 'kabupaten' => 'Malang', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -8.4180, 'lng' => 112.6400, 'hidden' => true,
        'commons' => 'Pantai Goa Cina', 'description' => 'Pantai pasir putih dengan pulau karang kecil di depannya dan goa di tebing. Ramai untuk berkemah dan menikmati sunrise.'],
    ['name' => 'Pantai Klayar', 'category' => 'Pantai', 'kecamatan' => 'Donorojo', 'kabupaten' => 'Pacitan', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -8.2240, 'lng' => 110.9480, 'hidden' => false,
        'commons' => 'Pantai Klayar', 'description' => 'Pantai berpasir putih dengan tebing karang dan "seruling samudra": semburan air dari celah karang yang berbunyi seperti seruling saat ombak besar.'],
    ['name' => 'Pantai Srau', 'category' => 'Pantai', 'kecamatan' => 'Pringkuku', 'kabupaten' => 'Pacitan', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -8.2250, 'lng' => 111.0520, 'hidden' => true,
        'commons' => 'Pantai Srau', 'description' => 'Tiga teluk kecil berpasir putih dengan karang-karang tinggi di sekitarnya. Spot memancing dan sunset favorit di Pacitan.'],
    ['name' => 'Pantai Lombang', 'category' => 'Pantai', 'kecamatan' => 'Batang-Batang', 'kabupaten' => 'Sumenep', 'ticket' => 10000, 'hours' => '24 jam', 'lat' => -6.9190, 'lng' => 114.0480, 'hidden' => true,
        'commons' => 'Pantai Lombang', 'description' => 'Pantai panjang di ujung timur Madura dengan hutan cemara udang yang hanya tumbuh di sedikit tempat di dunia. Pasirnya halus dan lautnya landai.'],

    // ================= PULAU & SNORKELING =================
    ['name' => 'Gili Labak', 'category' => 'Pulau & Snorkeling', 'kecamatan' => 'Talango', 'kabupaten' => 'Sumenep', 'ticket' => 10000, 'hours' => '07.00 – 16.00 (via perahu)', 'lat' => -7.2010, 'lng' => 114.0420, 'hidden' => true,
        'commons' => 'Gili Labak', 'description' => 'Pulau kecil berpasir putih di timur Madura yang bisa dikelilingi jalan kaki dalam ±30 menit. Air sebening kaca dan terumbu karang dangkal untuk snorkeling. Perahu ±1,5 jam dari Pelabuhan Kalianget.'],
    ['name' => 'Gili Ketapang', 'category' => 'Pulau & Snorkeling', 'kecamatan' => 'Sumberasih', 'kabupaten' => 'Probolinggo', 'ticket' => 15000, 'hours' => '07.00 – 16.00 (via perahu)', 'lat' => -7.6800, 'lng' => 113.2580, 'hidden' => true,
        'commons' => 'Gili Ketapang', 'description' => 'Pulau di Selat Madura ±30 menit naik perahu dari Pelabuhan Tanjung Tembaga Probolinggo. Spot snorkeling dengan ikan nemo dan karang warna-warni.'],
    ['name' => 'Bangsring Underwater', 'category' => 'Pulau & Snorkeling', 'kecamatan' => 'Wongsorejo', 'kabupaten' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '06.00 – 18.00', 'lat' => -7.9860, 'lng' => 114.4300, 'hidden' => false,
        'commons' => 'Bangsring underwater', 'description' => 'Kawasan konservasi terumbu karang berbasis masyarakat dengan rumah apung dan spot snorkeling langsung dari pantai. Titik keberangkatan perahu ke Pulau Tabuhan.'],
    ['name' => 'Pulau Tabuhan', 'category' => 'Pulau & Snorkeling', 'kecamatan' => 'Wongsorejo', 'kabupaten' => 'Banyuwangi', 'ticket' => 10000, 'hours' => '07.00 – 16.00 (via perahu)', 'lat' => -7.9650, 'lng' => 114.4520, 'hidden' => false,
        'commons' => 'Pulau Tabuhan Banyuwangi', 'description' => 'Pulau tak berpenghuni berpasir putih dengan air toska di Selat Bali, ±20 menit perahu dari Bangsring. Spot snorkeling dan kitesurfing.'],

    // ================= SAVANA & TAMAN NASIONAL =================
    ['name' => 'Taman Nasional Baluran (Savana Bekol)', 'category' => 'Savana & Taman Nasional', 'kecamatan' => 'Banyuputih', 'kabupaten' => 'Situbondo', 'ticket' => 15000, 'hours' => '07.30 – 16.00', 'lat' => -7.8460, 'lng' => 114.3720, 'hidden' => false,
        'commons' => 'Bekol savanna Baluran', 'description' => 'Savana luas berlatar Gunung Baluran dengan kerbau liar, rusa, merak, dan banteng. Dijuluki "Africa van Java", paling dramatis saat kemarau ketika rumput menguning.'],
    ['name' => 'Savana Sadengan', 'category' => 'Savana & Taman Nasional', 'kecamatan' => 'Tegaldlimo', 'kabupaten' => 'Banyuwangi', 'ticket' => 5000, 'hours' => '07.00 – 17.00', 'lat' => -8.6250, 'lng' => 114.3600, 'hidden' => true,
        'commons' => 'Banteng Alas Purwo', 'description' => 'Padang penggembalaan di Taman Nasional Alas Purwo. Dari menara pandang, kawanan banteng jawa dan rusa terlihat merumput pada pagi dan sore hari.'],
    ['name' => 'Taman Nasional Meru Betiri', 'category' => 'Savana & Taman Nasional', 'kecamatan' => 'Pesanggaran', 'kabupaten' => 'Banyuwangi', 'ticket' => 15000, 'hours' => '07.00 – 16.00', 'lat' => -8.5300, 'lng' => 113.8500, 'hidden' => false,
        'commons' => 'Meru Betiri National Park', 'description' => 'Hutan hujan tropis yang membentang dari Jember hingga Banyuwangi, rumah bagi lutung, rangkong, dan penyu. Pintu masuk menuju Sukamade dan Teluk Hijau.'],
    ['name' => 'De Djawatan', 'category' => 'Savana & Taman Nasional', 'kecamatan' => 'Cluring', 'kabupaten' => 'Banyuwangi', 'ticket' => 6000, 'hours' => '07.00 – 17.00', 'lat' => -8.4100, 'lng' => 114.2290, 'hidden' => false,
        'commons' => 'De Djawatan Benculuk', 'description' => 'Hutan trembesi berusia ratusan tahun dengan dahan menjuntai dan tanaman paku yang menempel, suasananya mirip hutan di film fantasi.'],
    ['name' => 'Bukit Teletubbies Bromo', 'category' => 'Savana & Taman Nasional', 'kecamatan' => 'Sukapura', 'kabupaten' => 'Probolinggo', 'ticket' => 0, 'hours' => '06.00 – 16.00', 'lat' => -7.9840, 'lng' => 112.9650, 'hidden' => false,
        'commons' => 'Bromo savanna', 'description' => 'Padang rumput berbukit di sisi selatan kaldera Bromo. Hijau saat musim hujan dan kecokelatan saat kemarau; termasuk dalam rute jeep Bromo.'],
    ['name' => 'Pasir Berbisik', 'category' => 'Savana & Taman Nasional', 'kecamatan' => 'Sukapura', 'kabupaten' => 'Probolinggo', 'ticket' => 0, 'hours' => '24 jam', 'lat' => -7.9660, 'lng' => 112.9480, 'hidden' => false,
        'commons' => 'Lautan Pasir Bromo', 'description' => 'Hamparan pasir vulkanik luas di kaldera Tengger yang berdesir saat tertiup angin. Termasuk dalam tiket kawasan Bromo dan rute jeep.'],

    // ================= GOA =================
    ['name' => 'Gua Tabuhan', 'category' => 'Goa', 'kecamatan' => 'Punung', 'kabupaten' => 'Pacitan', 'ticket' => 10000, 'hours' => '07.00 – 16.00', 'lat' => -8.1110, 'lng' => 110.9680, 'hidden' => true,
        'commons' => 'Gua Tabuhan Pacitan', 'description' => 'Goa kapur yang stalaktitnya berbunyi seperti gamelan saat dipukul. Warga sekitar sering memainkan "musik batu" untuk pengunjung.'],
];
