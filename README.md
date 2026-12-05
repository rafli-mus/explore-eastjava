<p align="center"><img src="public/images/logo.png" alt="Logo Explore EastJava" width="240"></p>

# Explore EastJava

Website paket **wisata alam Jawa Timur**: Bromo, Kawah Ijen, Semeru (Ranu Kumbolo), Tumpak Sewu, air terjun Malang, pantai Malang/Pacitan/Banyuwangi, Baluran, sampai Gili Labak di Madura. Fokusnya hanya wisata alam (gunung, danau, air terjun, pantai, pulau, savana, goa).
Dibuat untuk UAS Pemrograman Web Lanjut (Laravel 12 + MySQL + Blade + Vite + Tailwind CSS 4).

Fiturnya menggabungkan apa yang biasa ada di situs travel lokal Jawa Timur:
- open trip dan private trip
- harga per jumlah peserta
- antar jemput
- fotografer
- galeri, artikel, FAQ, dan kontak WhatsApp

Semuanya ditambah pemesanan online lengkap.

## Fitur

**Publik**
- **Beranda:** hero slideshow, pencarian paket, kategori, paket favorit, sorotan Bromo, destinasi populer, peta citra satelit (Esri) + cuaca langsung (Open-Meteo), hidden gems, layanan, cara pesan, kalender musim, trip finder, ulasan, artikel, dan FAQ.
- **Katalog destinasi:** 47 destinasi wisata alam di 13 kabupaten/kota dengan filter kategori, kabupaten, jenis, dan harga tiket, plus peta Leaflet (citra satelit Esri atau peta jalan OpenStreetMap). Halaman detail menampilkan paket yang mampir ke destinasi itu dan destinasi terdekat (rumus haversine).
- **Paket wisata:** tab open/private trip dan filter durasi, tema, budget, serta urutan. Halaman detail berisi:
  - itinerary per hari dan destinasi per hari
  - daftar termasuk / tidak termasuk
  - kartu penginapan beserta harga per malam
  - tabel harga bertingkat
  - add-on dan ulasan
- **Halaman lain:** penginapan mitra, galeri foto (masonry), artikel/tips, serta kontak dengan FAQ. Form kontak juga dipakai untuk permintaan trip custom.
- **Layout:** navbar, footer, dan tombol WhatsApp melayang.

**Wisatawan (login)**
- **Pesan paket:** pilih tanggal, jumlah peserta, add-on, dan titik jemput. Total dan DP dihitung langsung di browser, lalu **dihitung ulang di server**.
- **Pembayaran:** upload bukti transfer (DP 30% atau lunas, lalu pelunasan).
- **Setelah pesan:** batalkan pesanan, cetak e-voucher, dan beri ulasan setelah trip selesai.
- **Dashboard:** trip mendatang, jejak destinasi, dan rekomendasi paket. Halaman profil bisa mengganti foto profil dan password.

**Admin**
- **Dashboard:** statistik, grafik pendapatan, paket terlaris, dan pesanan 30 hari (Chart.js).
- **CRUD master data:** kategori, destinasi, penginapan, paket (destinasi per hari, itinerary, tier harga), add-on, artikel, dan pengguna.
- **Verifikasi pembayaran:** setujui atau tolak bukti transfer. Pesanan bisa ditandai selesai atau dibatalkan.
- **Laporan pendapatan:** filter periode dan paket, export CSV, dan cetak.
- **Moderasi:** ulasan dan kotak masuk pesan kontak.

## Pemetaan ke ketentuan UAS

| Ketentuan | Implementasi |
|---|---|
| Login/logout + ≥2 role | `admin` dan `wisatawan`. Gate `admin` di `AppServiceProvider`, middleware `can:admin`, dan `OrderPolicy` |
| Dashboard | `DashboardController` dengan tampilan berbeda per role |
| ≥2 CRUD master | Kategori, Destinasi, Penginapan, Paket, Add-on, Artikel, Pengguna |
| ≥1 transaksi | Pesanan (`orders` + pivot `addon_order`), Pembayaran (`payments`), Ulasan |
| ≥4 tabel berelasi | Lihat daftar relasi di bawah tabel ini |
| Validasi server | `StoreOrderRequest` (aturan + `after()` untuk batas peserta) dan `$request->validate()` di setiap controller |
| Search + filter | Destinasi, paket, penginapan, pesanan, pembayaran, laporan, ulasan, pengguna, pesan |
| Pagination | Semua daftar (`paginate()->withQueryString()`) |
| Upload file | Foto destinasi, penginapan, paket, sampul artikel, bukti transfer, dan avatar |

Relasi antartabel (Eloquent):
- `categories` 1–N `destinations`
- `destinations` N–N `packages` (pivot `day`)
- `packages` N–1 `accommodations`
- `packages` 1–N `package_prices`
- `orders` N–1 `packages`/`users`
- `orders` N–N `addons`
- `orders` 1–N `payments`
- `orders` 1–1 `reviews`
- `articles` N–1 `destinations`

Alur pemanggilan mengikuti pola: **route → middleware (`auth`, `can:admin`) → controller → model Eloquent → view Blade**.

## Menjalankan

```bash
composer install
npm install
cp .env.example .env        # atur DB_DATABASE=explore_eastjava
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm run build               # atau: npm run dev (saat mengembangkan)
php artisan serve
```

Akun demo (password `password`):
- Admin: `admin@eastjava.test`
- Wisatawan: `budi@eastjava.test`

Perintah lain:
- `php artisan orders:expire`: batalkan pesanan pending yang tidak dibayar lebih dari 24 jam. Terjadwal tiap jam lewat `php artisan schedule:work`.
- `php artisan wisata:foto`: unduh foto destinasi berlisensi CC dari Wikimedia Commons ke `database/data/photos` beserta kreditnya. Tambahkan `--fresh` untuk mengunduh ulang semua foto.
- `php artisan test`: jalankan feature test (SQLite in-memory).

## Sumber data & kredit

- **Harga:** semua harga paket, tiket, dan penginapan adalah **estimasi**. Angkanya dirangkum dari situs travel lokal Jawa Timur dan informasi publik tahun 2025–2026, bukan harga resmi. Nama penginapan sengaja generik (bukan hotel mitra sungguhan). Akun, pesanan, dan ulasan adalah **data contoh** untuk demo.
- **Foto destinasi:** Wikimedia Commons dan Openverse (CC BY, CC BY-SA, CC0, public domain). Kredit lengkap (judul, pembuat, lisensi, tautan sumber) disimpan di `database/data/photo-credits.json`. Setiap foto dipastikan unik (dicek md5), dan foto yang ternyata bukan lokasi aslinya dihapus. Destinasi yang tidak punya foto yang benar dikeluarkan dari katalog, jadi semua 47 destinasi berfoto asli lokasinya. Foto sampul khusus paket dan artikel ada di `database/data/photos-paket` dan `database/data/photos-artikel`.
- **Peta:** © OpenStreetMap contributors (Leaflet).
- **Kontak:** nomor WhatsApp, alamat, dan rekening di `config/wisata.php` adalah contoh.
