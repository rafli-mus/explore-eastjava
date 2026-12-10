# Rancangan: Alur Mitra, Harga Asli, Foto Unik HD, Tampilan HP

Tanggal: 2026-12-10 · Project: Explore EastJava (`c:\xampp\htdocs\projek_uas`, Laravel 12)

## 1. Tujuan dan alasan

Explore EastJava harus terasa seperti website travel agent sungguhan, bukan sekadar katalog paket.
Saat client membayar paket, semua pihak yang menjalankan trip (kendaraan, guide, penginapan)
otomatis tahu tugasnya. Harga, foto, dan tampilan HP juga harus meyakinkan dan jujur.

Pekerjaan dibagi lima, dikerjakan berurutan:

1. Alur 3 peran: client, admin, mitra (inti).
2. Harga disesuaikan dengan harga pasar asli.
3. Foto: satu foto hanya dipakai sekali di seluruh website, dan semuanya HD.
4. Tampilan HP dirapikan.
5. Demo statis di `rafli-mus.github.io/demo/eastjava` dibuat ulang.

### Bukan tujuan

- Tidak ada payment gateway. Pembayaran tetap lewat upload bukti transfer dan verifikasi admin.
- Tidak ada WhatsApp otomatis lewat API (berbayar dan tidak bisa jalan di demo).
- Tidak ada pembagian nomor kamar. Client cukup tahu menginap di penginapan mana.

### Yang membuatnya gagal walau secara teknis jalan

- Foto yang tidak sesuai lokasinya, atau foto yang sama muncul dua kali.
- Harga karangan tanpa sumber.
- Mitra menerima pesan yang isinya sama persis tanpa melihat perannya.

## 2. Pendekatan (cara pesan dikirim ke mitra)

| Pilihan | Untung | Rugi |
|---|---|---|
| **1. Kotak masuk di dashboard mitra + email** (DIPILIH) | Otomatis, gratis, mitra bisa menerima atau menolak, admin bisa memantau, bisa didemokan | Mitra harus login atau membuka email |
| 2. Kotak masuk + tombol WhatsApp (wa.me) | Dekat dengan kebiasaan mitra | Admin tetap harus klik kirim, jadi tidak 100% otomatis |
| 3. WhatsApp API otomatis (Fonnte/Wablas) | Benar-benar otomatis lewat WA | Berbayar, butuh nomor khusus, tidak jalan di demo |

User memilih **1**. Tombol "Hubungi via WA" (wa.me, berisi pesan yang sama) ditambahkan di sisi admin sebagai pelengkap, bukan sebagai saluran utama.

## 3. Bagian 1: Alur client, admin, mitra

### 3.1 Peran

- `wisatawan` (client): sudah ada.
- `admin`: sudah ada.
- `mitra`: **baru**. Satu akun mewakili satu usaha mitra.

Setelah login, tiap peran diarahkan ke dashboard-nya sendiri:
client ke `/dashboard`, admin ke `/admin`, mitra ke `/mitra`.

### 3.2 Data baru

**`partners`** (usaha mitra)
- `id`, `user_id` (akun login, unique), `name`, `type` (`kendaraan` | `guide` | `penginapan`)
- `phone`, `email`, `address`, `kabupaten`
- `accommodation_id` (nullable). Diisi hanya untuk mitra penginapan, menghubungkan ke data penginapan yang tampil di website.
- `vehicle_info` (nullable, misalnya "Jip 4x4 Hardtop, 4 unit") untuk kendaraan. `languages` (nullable) untuk guide.
- `is_active`

**`package_partner`** (mitra yang menjalankan sebuah paket, diatur admin)
- `package_id`, `partner_id`
- `role`: `kendaraan` | `guide` | `penginapan`
- `day`: hari ke berapa tugas dimulai (1 = hari keberangkatan)
- `time`: jam tugas (kendaraan = jam berangkat atau jemput, guide = jam standby, penginapan = jam check-in)
- `location`: titik kumpul, titik jemput, atau alamat penginapan
- `nights`: khusus penginapan, berapa malam
- `instructions`: catatan tetap dari admin, misalnya "bawa masker gas untuk peserta"
- Satu paket bisa punya lebih dari satu mitra dengan peran yang sama. Contoh: mobil Surabaya–Tumpang lalu jip 4x4 Bromo.

Jam diisi admin, dan form langsung diisi otomatis dari jam pertama di itinerary hari itu
(itinerary sekarang berbentuk teks seperti `"00.30 Penjemputan di Malang/Batu"`). Admin boleh mengubahnya.

**`partner_tasks`** (pesan atau tugas yang diterima mitra untuk satu pesanan)
- `order_id`, `partner_id`, `package_partner_id` (nullable, untuk tugas tambahan manual)
- `role`, `starts_at` (datetime = `travel_date` + (`day` − 1) hari + `time`), `ends_at` (penginapan: tanggal check-out)
- `location`, `pax`, `contact_name`, `contact_phone`, `pickup_point` (snapshot dari pesanan)
- `message`: teks pesan lengkap yang di-generate sesuai peran (lihat 3.4), disimpan sebagai snapshot
- `status`: `baru` | `diterima` | `ditolak` | `selesai` | `dibatalkan`
- `partner_note`: catatan dari mitra, misalnya nama sopir dan plat nomor, atau nama guide yang bertugas
- `responded_at`, `completed_at`
- Unique: (`order_id`, `package_partner_id`). Verifikasi yang dobel tidak boleh membuat tugas dobel.

### 3.3 Algoritma (urutan kejadian)

1. **Client memesan** paket. Pesanan berstatus `pending`. Belum ada pesan ke mitra.
2. **Client upload bukti bayar** (DP atau lunas).
3. **Admin memverifikasi** pembayaran pertama. Pesanan berubah menjadi `confirmed` (logika lama di `Admin\PaymentController@verify`).
4. **Dalam transaksi yang sama**, sistem menjalankan `TaskDispatcher::dispatch($order)`:
   - Ambil semua `package_partner` milik paket pesanan.
   - Untuk tiap baris: hitung `starts_at`, susun `message` sesuai peran, lalu buat `partner_tasks` dengan status `baru`. Jika sudah ada, lewati (idempoten).
   - Setelah transaksi berhasil (`afterCommit`), kirim notifikasi email ke tiap mitra (Laravel Notification, channel `mail` + `database`). Lokal memakai `MAIL_MAILER=log`.
   - Jika paket belum punya mitra sama sekali, admin melihat peringatan "Paket ini belum punya mitra. Tugas tidak terkirim."
5. **Mitra membuka `/mitra`** dan melihat tugas baru (ada badge jumlahnya). Mitra lalu:
   - **Terima**, boleh mengisi catatan (nama sopir dan plat, atau nama guide). Status menjadi `diterima`.
   - **Tolak**, wajib mengisi alasan. Status menjadi `ditolak`, dan admin mendapat notifikasi.
6. **Admin memantau** status semua tugas di halaman detail pesanan. Jika ada yang menolak, admin memilih mitra lain dengan tipe sama lewat tombol "Alihkan ke mitra lain". Tugas baru dibuat, dan tugas lama tetap tersimpan sebagai riwayat.
7. **Client melihat** di halaman pesanannya bagian "Tim perjalanan Anda". Isinya muncul per peran begitu mitra menerima:
   - Kendaraan: nama mitra, jam jemput, titik jemput, catatan sopir dan plat.
   - Guide: nama, jam dan lokasi standby.
   - Penginapan: nama penginapan, alamat, tanggal check-in dan check-out.
   - Sebelum mitra menerima, yang tampil "Menunggu konfirmasi mitra".
8. **Setelah trip**: mitra menandai tugas `selesai`. Admin tetap yang menandai pesanan `done` (logika lama), lalu client bisa memberi ulasan.
9. **Pembatalan**: jika admin membatalkan pesanan yang sudah `confirmed`, semua tugas yang belum selesai berubah menjadi `dibatalkan` dan mitra mendapat notifikasi pembatalan.

### 3.4 Isi pesan per peran (contoh)

**Kendaraan**
> Tugas baru EJ-2412-0007 · Bromo Sunrise dari Malang
> Jemput: Sabtu, 14 Des 2026 pukul 00.30
> Titik jemput: Hotel Tugu Malang (dari pesanan client)
> Peserta: 4 orang · Kontak: Budi Santoso 0812xxxx
> Rute: Malang → Tumpang (ganti jip) → Penanjakan → Kawah Bromo → kembali ke Malang ±12.00
> Catatan admin: …

**Guide**
> Tugas baru EJ-2412-0007 · Ijen Blue Fire Midnight Trip
> Standby: Sabtu, 14 Des 2026 pukul 01.30 di Paltuding
> Peserta: 4 orang · Kontak rombongan: Budi Santoso 0812xxxx
> Jadwal: 03.30 blue fire, 05.30 sunrise, 09.00 kembali
> Catatan admin: siapkan masker gas untuk 4 orang

**Penginapan**
> Reservasi baru EJ-2412-0007 · Bromo & Madakaripura 2D1N
> Tamu: Budi Santoso, 4 orang · 0812xxxx
> Check-in: Sabtu, 14 Des 2026 ±16.00 · Check-out: Minggu, 15 Des 2026 (1 malam)
> Catatan admin: …

Isi "Rute" atau "Jadwal" diambil dari itinerary paket pada hari yang sama.

### 3.5 Open trip

- Open trip memakai alur yang sama. Mitra dipasang per paket. Open trip yang termasuk penginapan punya baris `penginapan` di `package_partner`. Yang tidak termasuk, tidak punya.
- Satu pesanan menghasilkan satu tugas. Di dashboard mitra, tugas **dikelompokkan per tanggal + paket**, dengan total peserta dan daftar rombongan. Dengan begitu sopir open trip melihat satu keberangkatan, misalnya 12 orang dari 4 pesanan, bukan 4 tugas yang terpisah-pisah.

### 3.6 Halaman baru dan halaman yang berubah

- **Mitra** (`/mitra`, middleware `can:mitra`)
  - Dashboard: tugas hari ini, tugas mendatang (dikelompokkan seperti 3.5), dan jumlah tugas baru.
  - Detail tugas: isi pesan, tombol Terima / Tolak / Selesai, kolom catatan.
  - Riwayat tugas, dengan filter status.
  - Profil usaha (hanya bisa dilihat; diubah lewat admin).
- **Admin**
  - CRUD Mitra. Saat membuat mitra, akun login `mitra` ikut dibuat.
  - Form paket: bagian "Mitra pelaksana" (tambah baris: peran, mitra, hari, jam, lokasi, malam, catatan).
  - Detail pesanan: tabel status tugas mitra, tombol "Alihkan ke mitra lain", tombol "Hubungi via WA".
  - Dashboard: kartu "Tugas ditolak / belum direspons > 24 jam".
- **Client**
  - Detail pesanan: bagian "Tim perjalanan Anda".
- **Login**: diarahkan sesuai peran. Navbar menampilkan menu sesuai peran.

### 3.7 Keamanan

- Mitra hanya bisa melihat dan mengubah tugas miliknya sendiri (Policy `PartnerTaskPolicy`). Mitra lain mendapat 403.
- Mitra tidak bisa melihat total harga pesanan, hanya data yang diperlukan untuk tugasnya.
- Akun mitra hanya dibuat oleh admin. Halaman register umum tetap hanya membuat akun `wisatawan`.

### 3.8 Data contoh (seeder)

- Mitra contoh: beberapa jip Bromo, kendaraan Banyuwangi, kendaraan Malang, guide Ijen, guide Bromo, dan mitra penginapan (terhubung ke data `accommodations` yang sudah ada).
- **Nama mitra tetap generik** sampai user mendapat izin dari mitra aslinya. User yang mengurus izin itu. Setelah ada izin, nama asli dimasukkan lewat CRUD admin, tanpa perlu mengubah kode.
- Semua paket aktif diberi mitra pelaksana yang masuk akal sesuai isi `includes`-nya. Paket tanpa "Pemandu" tidak diberi guide.
- Pesanan contoh berstatus `confirmed` atau `done` punya tugas dengan berbagai status, supaya dashboard mitra tidak kosong.
- Akun demo: `mitra-jip@eastjava.test`, `mitra-guide@eastjava.test`, `mitra-inap@eastjava.test` (password `password`).

### 3.9 Tes

Feature test (PHPUnit, database sqlite in-memory seperti `WisataFlowTest`):
- Verifikasi pembayaran pertama membuat satu tugas per `package_partner`, dengan `starts_at` dan isi pesan yang benar.
- Verifikasi pembayaran kedua (pelunasan) tidak membuat tugas dobel.
- Mitra A tidak bisa membuka tugas mitra B (403).
- Tolak, lalu alihkan, membuat tugas baru. Tugas lama tetap tersimpan.
- Pembatalan pesanan mengubah tugas menjadi `dibatalkan`.
- Login mitra diarahkan ke `/mitra`. Client tidak bisa membuka `/mitra`.
- Client melihat detail mitra hanya setelah tugas `diterima`.

## 4. Bagian 2: Harga asli

- Untuk tiap paket, cari harga pasar Desember 2026 dari minimal 3 operator tur online (situs atau marketplace seperti Traveloka/Tiket/Klook dan situs operator lokal) dengan rute dan durasi yang setara. Pakai **median**, dibulatkan ke Rp5.000.
- Tingkat harga per jumlah peserta (`package_prices`) tetap ada, tapi faktor pengalinya disesuaikan dengan pola harga pasar (private trip 2 orang jauh lebih mahal per orang).
- Harga penginapan per malam dan addon (sewa kuda, ojek Ijen, tiket) dicek dengan cara yang sama. Tiket masuk memakai tarif resmi yang berlaku.
- Sumber dicatat di `docs/sumber-harga.md` (paket, harga per sumber, tautan, tanggal cek).
- Website tetap menulis "harga perkiraan, dicek Desember 2026" (aturan jujur).

## 5. Bagian 3: Foto unik dan HD

Aturan:
- **Satu file foto hanya dipakai oleh satu hal** di seluruh website: destinasi, paket, penginapan, kendaraan, artikel, galeri, dan hero beranda. Foto sampul paket bukan salinan foto destinasi.
- Minimal lebar asli **1920 px** untuk hero dan sampul, **1600 px** untuk kartu dan galeri.
- Tetap dari Wikimedia Commons, dicek manual bahwa isi foto sesuai judul dan lokasinya, dan kreditnya dicatat di `photo-credits.json`.
- Jika tidak ada foto unik yang layak, item itu **tidak ditampilkan** (aturan lama). Paket yang kehilangan foto unik dilaporkan ke user dulu sebelum dihapus.

Teknis:
- Setiap foto dibuat dalam beberapa ukuran WebP (800, 1600, 2400 px) dan ditampilkan dengan `srcset`/`sizes`. HP mendapat gambar tajam tapi ringan.
- Test otomatis: tidak ada dua item yang memakai path foto sama, dan tidak ada dua file dengan hash sama.
- Kondisi sekarang: 39 file kembar dan 87 dari 124 foto di bawah 1600 px.

## 6. Bagian 4: Tampilan HP

- Screenshot semua halaman utama di lebar 375 px dan 414 px (client, admin, dan mitra), lalu perbaiki yang berantakan: navbar, tabel admin (diubah menjadi kartu di HP), form pesan, kartu paket, galeri.
- Target: tidak ada scroll ke samping, teks minimal 14 px, tombol minimal 44 px tinggi.

## 7. Bagian 5: Demo statis

- Script pembuat demo lama sudah hilang. Dibuat ulang sebagai `tools/build-demo.mjs` di repo `projek_uas` dan di-commit, supaya tidak hilang lagi. Script ini menyalin halaman Laravel yang sedang berjalan ke HTML statis untuk folder `g` (tamu), `u` (client), `a` (admin), dan `m` (mitra, baru).
- Di demo, tombol yang mengubah data hanya menampilkan pemberitahuan "mode demo" (seperti `demo-shim.js` sekarang).

## 8. Diserahkan ke pembuat

- Nama class, struktur folder view, dan komponen Blade.
- Desain visual dashboard mitra, mengikuti gaya panel admin yang sudah ada.
- Format teks email (memakai isi `message` yang sama).

## 9. Keputusan saya (cek ulang)

- Jam tugas diisi admin per paket, otomatis diambil dari itinerary dan boleh diubah.
- Tugas dibuat saat pembayaran **pertama** diverifikasi (DP sudah cukup), bukan menunggu lunas.
- Open trip: satu tugas per pesanan, tetapi tampil dikelompokkan per keberangkatan.
- Mitra menolak, lalu admin yang mengalihkan secara manual (tidak otomatis ke mitra lain).
- Mitra tidak melihat harga pesanan.
- Nama mitra di data contoh tetap generik sampai ada izin.
