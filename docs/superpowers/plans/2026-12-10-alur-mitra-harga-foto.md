# Alur Mitra, Harga Asli, Foto Unik HD, Tampilan HP — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Tambah peran mitra (kendaraan/guide/penginapan) yang otomatis menerima tugas berbeda per peran setelah pembayaran pertama diverifikasi, lalu sesuaikan harga ke pasar, jadikan semua foto unik dan HD, rapikan tampilan HP, dan buat ulang demo statis.

**Architecture:** Tabel baru `partners`, `package_partner`, `partner_tasks`. Service `App\Services\TaskDispatcher` dipanggil di dalam transaksi verifikasi pembayaran (dan saat pembatalan). Notifikasi Laravel (`mail` + `database`) dikirim `afterCommit`. Panel mitra di `/mitra` memakai layout `layouts.panel` yang sudah ada.

**Tech Stack:** Laravel 12, PHP 8.2+, MySQL (dev) / sqlite in-memory (test), Blade, Tailwind 4, Vite, PHPUnit. Gambar: Python Pillow untuk varian WebP. Demo: Node + Playwright.

**Spec:** `docs/superpowers/specs/2026-12-10-alur-mitra-harga-foto-design.md`

## Global Constraints

- Semua teks UI dan komentar kode dalam Bahasa Indonesia, komentar ramah pemula.
- Peran user: `wisatawan`, `admin`, `mitra` (konstanta di `User`).
- Tipe/peran mitra: `kendaraan` | `guide` | `penginapan`.
- Status tugas: `baru` | `diterima` | `ditolak` | `selesai` | `dibatalkan`.
- Tugas dibuat saat pembayaran **pertama** diverifikasi; idempoten (unique `order_id` + `package_partner_id`).
- Mitra tidak pernah melihat harga pesanan.
- Nama mitra di seeder generik.
- Foto: hanya Wikimedia Commons, dicek visual, kredit di `photo-credits.json`; satu file = satu pemakaian; lebar asli ≥1920 px (hero/sampul) dan ≥1600 px (kartu/galeri).
- Harga: median ≥3 sumber, bulat ke Rp5.000, sumber di `docs/sumber-harga.md`, situs tetap menyebut "harga perkiraan, dicek Desember 2026".
- HP: tidak ada scroll horizontal di 375 px; teks ≥14 px; tombol ≥44 px tinggi.
- Jalankan test: `php artisan test` (sqlite in-memory dari `phpunit.xml`).

## Review Focus

- Pembayaran pelunasan diverifikasi setelah DP → tidak boleh ada tugas dobel (test di Task 3).
- Paket tanpa mitra diverifikasi → pesanan tetap `confirmed`, admin melihat peringatan, tidak error (test di Task 3).
- Mitra membuka URL tugas mitra lain atau mencoba aksi pada tugas `dibatalkan` → 403 / ditolak (test di Task 5).
- Tugas hari ke-2 paket 2D1N dengan `time` 03.30 → `starts_at` = `travel_date + 1 hari 03:30` (test di Task 2).
- Mitra dinonaktifkan (`is_active=false`) tetap di `package_partner` → dilewati saat dispatch, admin diperingatkan (test di Task 3).

---

### Task 1: Peran mitra, tabel, dan model

**Files:**
- Create: `database/migrations/2026_12_10_000001_create_partners_tables.php`
- Create: `app/Models/Partner.php`, `app/Models/PackagePartner.php`, `app/Models/PartnerTask.php`
- Modify: `app/Models/User.php` (konstanta `ROLE_MITRA = 'mitra'`, `isMitra()`, relasi `partner(): HasOne`)
- Modify: `app/Models/Package.php` (relasi `partnerAssignments(): HasMany` ke `PackagePartner`, urut `day`, `time`)
- Modify: `app/Models/Order.php` (relasi `partnerTasks(): HasMany`)
- Modify: `app/Providers/AppServiceProvider.php` (`Gate::define('mitra', fn (User $u) => $u->isMitra())`)
- Test: `tests/Feature/MitraModelTest.php`

**Interfaces:**
- Produces:
  - `partners`: `id, user_id (unique, fk users cascade), name(120), type(20), phone(20), email nullable, address nullable, kabupaten(60), accommodation_id nullable fk nullOnDelete, vehicle_info nullable, languages nullable, is_active bool default true, timestamps`
  - `package_partner`: `id, package_id fk cascade, partner_id fk restrict, role(20), day tinyint default 1, time (time), location(150) nullable, nights tinyint default 0, instructions(255) nullable, timestamps`
  - `partner_tasks`: `id, order_id fk cascade, partner_id fk restrict, package_partner_id nullable fk nullOnDelete, role, starts_at datetime, ends_at datetime nullable, location nullable, pax, contact_name, contact_phone, pickup_point nullable, message text, status(20) default 'baru', partner_note(255) nullable, responded_at, completed_at, timestamps; unique(order_id, package_partner_id); index(partner_id, status, starts_at)`
  - `Partner::TYPES = ['kendaraan' => 'Kendaraan', 'guide' => 'Guide', 'penginapan' => 'Penginapan']`
  - `PartnerTask::STATUS_BARU|DITERIMA|DITOLAK|SELESAI|DIBATALKAN`, `PartnerTask::STATUSES` (label), `isOpen(): bool` (baru/diterima)
  - Relasi: `Partner::user()`, `Partner::accommodation()`, `Partner::tasks()`; `PartnerTask::order()`, `partner()`, `assignment()`

- [ ] **Step 1: Tulis test `MitraModelTest`**: `test_user_mitra_punya_partner_dan_gate_mitra` (buat user role `mitra` + partner; assert `$user->isMitra()`, `$user->partner->type === 'guide'`, `Gate::forUser($user)->allows('mitra')`, `! Gate::forUser($admin)->allows('mitra')`) dan `test_paket_punya_penugasan_urut_hari_jam` (2 baris `package_partner` hari 2 jam 03:30 dan hari 1 jam 14:00 → `partnerAssignments->pluck('day')` = `[1, 2]`).
- [ ] **Step 2:** `php artisan test --filter=MitraModelTest` → FAIL (tabel/kelas belum ada).
- [ ] **Step 3:** Buat migrasi, model, relasi, gate sesuai Interfaces.
- [ ] **Step 4:** `php artisan test` → semua PASS (termasuk `WisataFlowTest` lama).
- [ ] **Step 5:** Commit `Tambah peran mitra beserta tabel partners, package_partner, partner_tasks`.

### Task 2: Penyusun pesan per peran

**Files:**
- Create: `app/Services/TaskMessage.php`
- Test: `tests/Unit/TaskMessageTest.php` (pakai `Tests\TestCase` + `RefreshDatabase` karena butuh model)

**Interfaces:**
- Consumes: model Task 1.
- Produces:
  - `TaskMessage::startsAt(Order $order, PackagePartner $a): Carbon` = `travel_date` + (`day` − 1) hari, jam = `time`.
  - `TaskMessage::endsAt(Order $order, PackagePartner $a): ?Carbon` = penginapan: `startsAt` tanggal + `nights` hari jam 12:00; lainnya `null`.
  - `TaskMessage::location(Order $order, PackagePartner $a): ?string` = kendaraan dengan `day == 1` → `pickup_point` pesanan jika diisi, jika tidak `location`; lainnya `location`.
  - `TaskMessage::build(Order $order, PackagePartner $a): string` — format persis seperti spec §3.4. Baris "Rute"/"Jadwal" = aktivitas itinerary hari `day` digabung " → " (kendaraan) atau ", " (guide). Tanggal pakai `translatedFormat('l, j M Y')` locale `id`, jam `H.i`. Penginapan tidak punya baris rute. Baris "Catatan admin" hanya jika `instructions` terisi. Tidak pernah memuat harga.

- [ ] **Step 1: Tulis test**:
  - `test_starts_at_hari_kedua`: travel_date 2026-12-14, day 2, time 03:30 → `2026-12-15 03:30:00`.
  - `test_ends_at_penginapan_dua_malam`: day 1, time 14:00, nights 2 → `2026-12-16 12:00:00`; kendaraan → `null`.
  - `test_pesan_kendaraan`: memuat `"Jemput: Senin, 14 Des 2026 pukul 00.30"`, `"Titik jemput: Hotel Tugu Malang"` (pickup_point pesanan), `"Peserta: 4 orang"`, dan `"Rute: "`; `assertStringNotContainsString('Rp', …)`.
  - `test_pesan_guide`: memuat `"Standby: "` dan lokasi `"Paltuding"`.
  - `test_pesan_penginapan`: memuat `"Check-in: "`, `"Check-out: "`, `"(2 malam)"`, tidak memuat `"Rute"`.
- [ ] **Step 2:** `php artisan test --filter=TaskMessageTest` → FAIL.
- [ ] **Step 3:** Implementasi `TaskMessage` (static methods).
- [ ] **Step 4:** Test PASS.
- [ ] **Step 5:** Commit `Tambah penyusun pesan tugas mitra per peran`.

### Task 3: Dispatcher tugas + hook verifikasi pembayaran + notifikasi

**Files:**
- Create: `app/Services/TaskDispatcher.php`
- Create: `app/Notifications/TugasMitraBaru.php`, `app/Notifications/TugasMitraDibatalkan.php`, `app/Notifications/TugasDitolakMitra.php`
- Create: migrasi tabel `notifications` (`php artisan notifications:table`) jika belum ada
- Modify: `app/Http/Controllers/Admin/PaymentController.php` (`verify`)
- Modify: `app/Http/Controllers/OrderController.php` (`adminCancel`)
- Test: `tests/Feature/TaskDispatchTest.php`

**Interfaces:**
- Consumes: `TaskMessage::*` (Task 2).
- Produces:
  - `TaskDispatcher::dispatch(Order $order): DispatchResult` — membuat tugas `baru` untuk tiap `partnerAssignments` paket yang mitranya `is_active`; lewati yang sudah ada (`firstOrCreate` pada `order_id`+`package_partner_id`); kirim `TugasMitraBaru` ke `partner->user` via `DB::afterCommit`. `DispatchResult` = readonly class `{int $created, int $skippedInactive, bool $noPartners}`.
  - `TaskDispatcher::cancel(Order $order): int` — set semua tugas `isOpen()` → `dibatalkan`, kirim `TugasMitraDibatalkan`; kembalikan jumlahnya.
  - `TaskDispatcher::reassign(PartnerTask $old, Partner $new): PartnerTask` — tugas baru (`package_partner_id = null`, salin data, `partner_id` baru, `message` dibangun ulang dari assignment lama), tugas lama tetap `ditolak`.
  - Notifikasi: channel `['mail', 'database']`; mail subject `"Tugas baru {kode} · {paket}"` / `"Tugas dibatalkan {kode}"`; body = `message`. `TugasDitolakMitra` dikirim ke semua admin.
- Di `verify`: panggil `dispatch` hanya ketika status pesanan berubah `pending → confirmed`, di dalam transaksi; flash `warning` "Paket ini belum punya mitra. Tugas tidak terkirim." jika `noPartners`, atau "N mitra nonaktif dilewati." jika `skippedInactive > 0`.
- Di `adminCancel`: jika pesanan `confirmed`, panggil `cancel`.

- [ ] **Step 1: Tulis test** (pola setup seperti `WisataFlowTest`, `Notification::fake()`):
  - `test_verifikasi_pertama_membuat_tugas_per_mitra`: paket dengan 3 assignment (kendaraan, guide, penginapan) → 3 `partner_tasks` status `baru`, `Notification::assertSentTo($mitraJip, TugasMitraBaru::class)`.
  - `test_verifikasi_pelunasan_tidak_menduplikasi`: verifikasi DP lalu pelunasan → tetap 3 tugas.
  - `test_paket_tanpa_mitra_tetap_confirmed_dengan_peringatan`: 0 tugas, order `confirmed`, `assertSessionHas('warning')`.
  - `test_mitra_nonaktif_dilewati`: 1 dari 3 nonaktif → 2 tugas, warning memuat `"1 mitra nonaktif"`.
  - `test_admin_batalkan_pesanan_membatalkan_tugas`: tugas `baru`/`diterima` → `dibatalkan`; tugas `selesai` tetap; `assertSentTo(..., TugasMitraDibatalkan::class)`.
- [ ] **Step 2:** Test FAIL.
- [ ] **Step 3:** Implementasi dispatcher, notifikasi, hook controller.
- [ ] **Step 4:** `php artisan test` → semua PASS.
- [ ] **Step 5:** Commit `Kirim tugas otomatis ke mitra saat pembayaran pertama diverifikasi`.

### Task 4: Login diarahkan sesuai peran

**Files:**
- Modify: `app/Http/Controllers/Auth/LoginController.php:26`
- Modify: `app/Http/Controllers/DashboardController.php` (mitra → redirect `route('mitra.dashboard')`)
- Modify: `app/Http/Controllers/OrderController.php:62` (mitra juga tidak boleh membuat pesanan, `abort_if(! $user->isWisatawan() ...)`)
- Test: `tests/Feature/MitraAksesTest.php` (dibuat di sini, dilanjutkan Task 5)

**Interfaces:**
- Produces: `User::isWisatawan(): bool`; `User::homeRoute(): string` → `'dashboard'` (wisatawan & admin, sesuai perilaku sekarang) atau `'mitra.dashboard'`.

- [ ] **Step 1: Tulis test** `test_login_mitra_diarahkan_ke_panel_mitra` (POST `/login` → redirect `/mitra`), `test_wisatawan_tidak_bisa_buka_mitra` (GET `/mitra` → 403), `test_mitra_tidak_bisa_buka_admin` (GET `/admin/packages` → 403), `test_mitra_tidak_bisa_memesan` (GET `/pesanan/baru` → 403).
- [ ] **Step 2:** FAIL. **Step 3:** Implementasi (route `/mitra` dibuat minimal di Task 5; di sini cukup daftarkan route group `mitra.` dengan `can:mitra` + dashboard placeholder). **Step 4:** PASS. **Step 5:** Commit `Arahkan login sesuai peran dan kunci akses mitra`.

### Task 5: Panel mitra

**Files:**
- Create: `app/Http/Controllers/Mitra/DashboardController.php`, `app/Http/Controllers/Mitra/TaskController.php`
- Create: `app/Policies/PartnerTaskPolicy.php`
- Create: `resources/views/mitra/dashboard.blade.php`, `resources/views/mitra/tasks/index.blade.php`, `resources/views/mitra/tasks/show.blade.php`, `resources/views/mitra/profile.blade.php`
- Modify: `routes/web.php` (group `prefix('mitra')->name('mitra.')->middleware('can:mitra')`)
- Modify: `resources/views/layouts/panel.blade.php` (menu mitra + badge jumlah tugas `baru`)
- Test: `tests/Feature/MitraAksesTest.php`

**Interfaces:**
- Routes: `GET /mitra` `mitra.dashboard`; `GET /mitra/tugas` `mitra.tasks.index` (filter `?status=`); `GET /mitra/tugas/{task}` `mitra.tasks.show`; `PATCH /mitra/tugas/{task}/terima` `mitra.tasks.accept` (`partner_note` opsional ≤255); `PATCH /mitra/tugas/{task}/tolak` `mitra.tasks.reject` (`partner_note` wajib); `PATCH /mitra/tugas/{task}/selesai` `mitra.tasks.complete`; `GET /mitra/profil` `mitra.profile`.
- Policy: `view` = `task->partner_id === user->partner->id`; `respond` = view && status `baru`; `complete` = view && status `diterima` && `starts_at <= now()`.
- Tolak → kirim `TugasDitolakMitra` ke admin (Task 3).
- Dashboard: "Hari ini" dan "Mendatang" dikelompokkan per `starts_at` tanggal + `order.package_id` → tiap grup tampil nama paket, jam, total `pax`, daftar rombongan (kode, nama kontak, telp, titik jemput, status). Tidak ada harga.

- [ ] **Step 1: Tulis test**: `test_mitra_melihat_tugasnya_sendiri`, `test_mitra_lain_dapat_403` (GET show tugas milik partner lain → 403), `test_terima_tugas_menyimpan_catatan` (status `diterima`, `responded_at` terisi), `test_tolak_wajib_alasan` (tanpa note → error validasi; dengan note → `ditolak` + `TugasDitolakMitra` ke admin), `test_tidak_bisa_merespons_tugas_dibatalkan` (403), `test_dashboard_mengelompokkan_open_trip` (2 pesanan paket sama tanggal sama → teks `"7 orang"` dari pax 3+4, satu judul grup), `test_halaman_mitra_tidak_memuat_harga` (`assertDontSee('Rp')`).
- [ ] **Step 2:** FAIL. **Step 3:** Implementasi. **Step 4:** PASS + cek manual di browser 375 px. **Step 5:** Commit `Tambah panel mitra: daftar tugas, terima, tolak, selesai`.

### Task 6: Admin — CRUD mitra, mitra pelaksana di form paket, status tugas di pesanan

**Files:**
- Create: `app/Http/Controllers/Admin/PartnerController.php` + views `resources/views/admin/partners/{index,form}.blade.php`
- Modify: `app/Http/Controllers/Admin/PackageController.php` (`formData`, `validatedData`, `store`, `update`: sinkron `package_partner`)
- Modify: `resources/views/admin/packages/` form (bagian "Mitra pelaksana", baris dinamis; tombol "Isi jam dari itinerary")
- Create: `app/Http/Controllers/Admin/PartnerTaskController.php` (`reassign`)
- Modify: `resources/views/orders/show.blade.php` (tampilan admin: tabel tugas + tombol alihkan + tombol "Hubungi via WA")
- Modify: `resources/views/dashboard/admin.blade.php` + `DashboardController::admin()` (kartu tugas ditolak / `baru` > 24 jam)
- Modify: `routes/web.php`, `resources/views/layouts/panel.blade.php`
- Test: `tests/Feature/AdminMitraTest.php`

**Interfaces:**
- Consumes: `TaskDispatcher::reassign` (Task 3).
- Routes: `Route::resource('partners', PartnerController::class)->except('show')` (nama `admin.partners.*`); `POST /admin/tugas/{task}/alihkan` `admin.tasks.reassign` (`partner_id` wajib, tipe sama dengan `task->role`, aktif).
- Store mitra: buat `User` role `mitra` (nama, email unik, telp, password) + `Partner` dalam satu transaksi. `penginapan` wajib `accommodation_id`.
- Form paket mengirim `partners[]` = `{partner_id, role, day (1..duration_days), time (H:i), location, nights (0..duration_nights), instructions}`; `role` harus sama dengan `partner.type`. Sinkron = hapus baris lama yang tidak dikirim, update/insert sisanya.
- Jam dari itinerary: JS kecil mengambil pola `/^(\d{2})\.(\d{2})/` dari aktivitas pertama hari tersebut.
- WA: `https://wa.me/{62…}?text={urlencode(message)}`; nomor `0…` → `62…`.

- [ ] **Step 1: Tulis test**: `test_admin_membuat_mitra_beserta_akun` (user role `mitra` ada, bisa login), `test_penginapan_wajib_terhubung_akomodasi`, `test_form_paket_menyimpan_mitra_pelaksana` (2 baris tersimpan dengan `day`, `time`), `test_role_harus_sesuai_tipe_mitra` (guide dipasang sebagai kendaraan → error), `test_alihkan_tugas_ditolak` (tugas baru untuk mitra lain status `baru`, tugas lama tetap `ditolak`, notifikasi terkirim), `test_alihkan_ke_tipe_berbeda_ditolak`.
- [ ] **Step 2:** FAIL. **Step 3:** Implementasi. **Step 4:** PASS. **Step 5:** Commit `Admin bisa mengelola mitra, memasang mitra di paket, dan mengalihkan tugas`.

### Task 7: Client — "Tim perjalanan Anda"

**Files:**
- Modify: `app/Http/Controllers/OrderController.php` (`show`: eager load `partnerTasks.partner.accommodation`)
- Create: `resources/views/orders/partials/tim-perjalanan.blade.php`; include di `orders/show.blade.php` (tampilan client) dan `orders/invoice.blade.php`
- Test: `tests/Feature/TimPerjalananTest.php`

**Interfaces:**
- Tampil hanya jika pesanan `confirmed`/`done`. Per peran: tugas aktif terbaru (abaikan `ditolak`/`dibatalkan`). `diterima`/`selesai` → detail (kendaraan: nama mitra, jam jemput, titik jemput, `partner_note`; guide: nama, jam & lokasi standby, `partner_note`; penginapan: nama akomodasi, alamat, check-in & check-out). `baru` → "Menunggu konfirmasi mitra".

- [ ] **Step 1: Tulis test**: `test_detail_mitra_muncul_setelah_diterima`, `test_menunggu_konfirmasi_sebelum_diterima` (`assertDontSee` nama mitra), `test_tugas_ditolak_tidak_ditampilkan`.
- [ ] **Step 2–4:** FAIL → implementasi → PASS. **Step 5:** Commit `Tampilkan tim perjalanan di halaman pesanan client`.

### Task 8: Seeder mitra dan tugas contoh

**Files:**
- Create: `database/seeders/MitraSeeder.php`; panggil dari `DatabaseSeeder` setelah paket & pesanan dibuat.
- Test: `tests/Feature/SeederMitraTest.php`

**Interfaces:**
- Mitra generik (contoh nama: "Jip Bromo Tengger 1", "Armada Banyuwangi", "Armada Malang Raya", "Guide Ijen", "Guide Bromo", satu mitra penginapan per `accommodations` yang dipakai paket).
- Akun demo: `mitra-jip@eastjava.test`, `mitra-guide@eastjava.test`, `mitra-inap@eastjava.test`, password `password`.
- Aturan pasang: semua paket aktif dapat kendaraan (jip jika `includes` memuat "Jip"); guide hanya jika `includes` memuat "Pemandu"; penginapan jika `accommodation_id` terisi (nights = `duration_nights`). Jam dari itinerary (regex Task 6), `location` = `meeting_point` untuk kendaraan.
- Pesanan contoh `confirmed`/`done` diberi tugas lewat `TaskDispatcher::dispatch`, lalu sebagian status diubah ke `diterima`/`selesai`/satu `ditolak`.

- [ ] **Step 1: Tulis test** `test_seeder_membuat_mitra_dan_tugas`: `$this->seed()` → user `mitra-jip@eastjava.test` ada; setiap paket aktif punya ≥1 `partnerAssignments`; paket tanpa "Pemandu" di `includes` tidak punya guide; ada tugas dengan status `baru`, `diterima`, `ditolak`.
- [ ] **Step 2–4:** FAIL → implementasi → PASS; `php artisan migrate:fresh --seed` sukses di MySQL lokal.
- [ ] **Step 5:** Commit `Tambah data contoh mitra dan tugas`.

### Task 9: Harga sesuai pasar

**Files:**
- Create: `docs/sumber-harga.md`
- Modify: `database/seeders/DatabaseSeeder.php` (harga paket, faktor tier `package_prices`, `price_per_night`, harga addon, `ticket_price` destinasi)
- Test: `tests/Feature/HargaTest.php`

- [ ] **Step 1:** Riset per paket (34 paket), penginapan, addon: ≥3 sumber per item dengan rute & durasi setara; catat di `docs/sumber-harga.md` tabel `| Item | Sumber 1 | Sumber 2 | Sumber 3 | Median | Dipakai | Dicek |` + tautan. Tiket masuk pakai tarif resmi (TN BTS, TWA Ijen, dll.).
- [ ] **Step 2:** Tentukan faktor tier dari pola harga pasar private trip (2/4/6/10 pax); catat alasannya di dokumen.
- [ ] **Step 3: Tulis test** `test_harga_paket_bulat_5000_dan_tier_menurun`: setelah seed, setiap `package_prices.price % 5000 === 0` dan harga per orang turun saat `min_pax` naik; `test_halaman_paket_menyebut_harga_perkiraan` (`assertSee('harga perkiraan')`).
- [ ] **Step 4:** Ubah seeder; test PASS.
- [ ] **Step 5:** Commit `Sesuaikan harga paket, penginapan, dan addon dengan harga pasar Desember 2026`.

### Task 10: Foto unik dan HD

**Files:**
- Create: `tools/foto/cek_foto.py` (laporan: lebar < ambang, hash kembar, path dipakai >1 kali)
- Create: `tools/foto/buat_varian.py` (buat `-800.webp`, `-1600.webp`, `-2400.webp` di samping file asli; lewati ukuran yang melebihi asli)
- Create: `resources/views/components/foto.blade.php` (`<x-foto :path="…" alt="…" sizes="…" />` → `<img srcset>` dengan fallback file asli, `loading="lazy"` kecuali `eager`)
- Modify: semua view yang menampilkan foto (kartu & detail destinasi/paket/penginapan, galeri, artikel, hero beranda, armada) → pakai `<x-foto>`
- Modify: `storage/app/public/**` (foto baru), `photo-credits.json`, seeder (path foto paket tidak lagi menyalin foto destinasi)
- Modify: `HomeController` (`coverOverride`) dan `GalleryController` agar tidak memakai ulang foto yang sudah dipakai item lain
- Test: `tests/Feature/FotoUnikTest.php`

- [ ] **Step 1: Tulis test** `test_tidak_ada_path_foto_dipakai_dua_kali` (kumpulkan `photo` dari destinations, packages, accommodations, articles + path galeri & hero dari controller → `count == count(unique)`), `test_tidak_ada_file_foto_kembar` (md5 semua file di `storage/app/public/{destinasi,paket,penginapan,galeri,artikel,armada}` unik), `test_foto_memenuhi_lebar_minimum` (sampul paket & hero ≥1920, lainnya ≥1600 via `getimagesize`), `test_setiap_foto_punya_kredit`.
- [ ] **Step 2:** Jalankan → FAIL (39 kembar, 87 kecil).
- [ ] **Step 3:** Jalankan `python tools/foto/cek_foto.py` → daftar foto yang perlu diganti. Cari pengganti di Wikimedia Commons per item (lokasi sama, lebar asli memenuhi ambang), cek visual satu per satu, unduh, catat kredit. Item tanpa pengganti layak → **catat dan tanyakan ke user sebelum menghapus**.
- [ ] **Step 4:** `python tools/foto/buat_varian.py`, pasang `<x-foto>` di view, ubah seeder/controller.
- [ ] **Step 5:** Test PASS; cek beranda & detail di 375 px bahwa gambar tajam.
- [ ] **Step 6:** Commit `Ganti foto kembar dan resolusi rendah dengan foto unik HD`.

### Task 11: Tampilan HP

**Files:**
- Create: `tools/demo/screenshot-hp.mjs` (Playwright: login sebagai tamu/client/admin/mitra, screenshot semua route utama di 375×812 dan 414×896, laporkan `document.documentElement.scrollWidth > innerWidth`)
- Modify: view yang gagal (navbar, tabel admin → kartu di `<md`, form pesan, kartu paket, galeri, panel mitra)

- [ ] **Step 1:** Jalankan script → daftar halaman yang overflow + screenshot.
- [ ] **Step 2:** Perbaiki per halaman (tabel admin: `hidden md:table` + daftar kartu `md:hidden`; tombol `min-h-11`; teks minimal `text-sm`).
- [ ] **Step 3:** Jalankan ulang → 0 halaman overflow; periksa screenshot secara visual.
- [ ] **Step 4:** `php artisan test` PASS; `npm run build` sukses.
- [ ] **Step 5:** Commit `Rapikan tampilan HP di semua halaman`.

### Task 12: Demo statis dibuat ulang

**Files:**
- Create: `tools/demo/build-demo.mjs` (crawl app yang berjalan di `php artisan serve`, tulis HTML ke folder target dengan prefix `/demo/eastjava`, folder `g` tamu, `u` client, `a` admin, `m` mitra; salin `build/`, `storage/`, `images/`, favicon; tulis `demo-shim.js` dengan `DEMO_CONF` daftar halaman per folder; form/aksi POST/PATCH di demo memunculkan pemberitahuan "Mode demo")
- Modify: `C:\Users\Rafli Musthofa\projects\rafli-mus.github.io\demo\eastjava\**`

- [ ] **Step 1:** `php artisan migrate:fresh --seed && npm run build && php artisan serve`, lalu `node tools/demo/build-demo.mjs "C:/Users/Rafli Musthofa/projects/rafli-mus.github.io/demo/eastjava"`.
- [ ] **Step 2:** Cek lokal (server statis di root repo github.io): beranda, detail paket, login demo ke tiap peran, panel mitra tampil, tidak ada link mati (script melaporkan 404).
- [ ] **Step 3:** Commit di `projek_uas` (`Tambah script pembuat demo statis`) dan di `rafli-mus.github.io` (`Perbarui demo Explore EastJava: panel mitra, harga, foto HD`); push keduanya.
- [ ] **Step 4:** Buka `https://rafli-mus.github.io/demo/eastjava/g/` setelah Pages update; cek di lebar HP.
