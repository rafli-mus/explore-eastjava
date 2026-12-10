<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Order;
use App\Models\Package;
use App\Models\Partner;
use App\Models\PartnerTask;
use App\Models\Payment;
use App\Models\User;
use App\Services\TaskDispatcher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data contoh mitra.
 * - Nama mitra GENERIK (bukan usaha asli) sampai ada izin dari mitra sungguhan.
 * - Setiap paket aktif dipasangi mitra pelaksana sesuai isi "includes"-nya.
 * - Pesanan terkonfirmasi/selesai diberi tugas dengan berbagai status.
 * Dipanggil dari DatabaseSeeder setelah paket dan pesanan dibuat.
 */
class MitraSeeder extends Seeder
{
    /** @var array<string, Partner> */
    private array $mitra = [];

    public function run(): void
    {
        // Email contoh tidak perlu benar-benar dikirim saat seeding.
        config(['mail.default' => 'array']);

        $this->buatMitra();
        $this->pasangKePaket();
        $this->tugasUntukPesanan();
        $this->pesananDemo();
        $this->akunUji();
    }

    /**
     * Akun pemilik website (admin) dan akun uji client & mitra dengan sandi sederhana.
     * GANTI SANDI setelah login pertama (Profil > Ganti password): sandi ini tertulis di repo publik.
     */
    private function akunUji(): void
    {
        $akun = [
            ['raflimusthofa9@gmail.com', 'Rafli Musthofa', 'admin123', User::ROLE_ADMIN, '081200000099'],
            ['client@eastjava.test', 'Client Uji', 'client123', User::ROLE_WISATAWAN, '081300000099'],
            ['mitra@eastjava.test', 'Mitra Uji Kendaraan', 'mitra123', User::ROLE_MITRA, '081400000099'],
        ];
        foreach ($akun as [$email, $nama, $sandi, $role, $hp]) {
            $user = new User(['name' => $nama, 'email' => $email, 'phone' => $hp, 'password' => $sandi]);
            $user->role = $role;
            $user->save();
            if ($role === User::ROLE_MITRA) {
                Partner::create([
                    'user_id' => $user->id, 'name' => $nama, 'type' => Partner::TYPE_KENDARAAN, 'phone' => $hp,
                    'email' => $email, 'kabupaten' => 'Malang', 'vehicle_info' => 'Hiace 14 kursi (akun uji)', 'is_active' => true,
                ]);
            }
        }
    }

    private function buatMitra(): void
    {
        // [kunci, nama, jenis, kabupaten, email, info]
        $daftar = [
            ['jip', 'Jip Bromo Tengger', 'kendaraan', 'Probolinggo', 'mitra-jip@eastjava.test', 'Jip 4x4 Hardtop, 8 unit'],
            ['mobil-malang', 'Armada Wisata Malang Raya', 'kendaraan', 'Malang', null, 'Toyota Hiace & Innova, 6 unit'],
            ['mobil-surabaya', 'Armada Wisata Surabaya', 'kendaraan', 'Surabaya', null, 'Toyota Hiace & Avanza, 5 unit'],
            ['mobil-banyuwangi', 'Armada Wisata Banyuwangi', 'kendaraan', 'Banyuwangi', null, 'Toyota Innova & Elf, 6 unit'],
            ['mobil-mataraman', 'Armada Wisata Madiun', 'kendaraan', 'Madiun', null, 'Toyota Hiace & Avanza, 4 unit'],
            ['guide-bromo', 'Guide Bromo Tengger', 'guide', 'Probolinggo', null, 'Indonesia, Inggris'],
            ['guide-ijen', 'Guide Ijen Banyuwangi', 'guide', 'Banyuwangi', 'mitra-guide@eastjava.test', 'Indonesia, Inggris, Prancis'],
            ['guide-malang', 'Guide Malang Raya', 'guide', 'Malang', null, 'Indonesia, Inggris'],
            ['guide-jatim', 'Guide Jelajah Jawa Timur', 'guide', 'Surabaya', null, 'Indonesia, Inggris'],
        ];

        foreach ($daftar as [$kunci, $nama, $jenis, $kab, $email, $info]) {
            $this->mitra[$kunci] = $this->simpanMitra($nama, $jenis, $kab, $email ?? 'mitra-'.$kunci.'@eastjava.test', [
                $jenis === 'kendaraan' ? 'vehicle_info' : 'languages' => $info,
            ]);
        }

        // Satu mitra penginapan untuk setiap penginapan yang dipakai paket.
        $dipakai = Package::whereNotNull('accommodation_id')->pluck('accommodation_id')->unique();
        foreach (Accommodation::whereIn('id', $dipakai)->orderBy('id')->get() as $acc) {
            $email = $acc->name === 'Penginapan Cemoro Lawang' ? 'mitra-inap@eastjava.test' : 'mitra-'.$acc->slug.'@eastjava.test';
            $this->mitra['inap-'.$acc->id] = $this->simpanMitra($acc->name, 'penginapan', $acc->kabupaten, $email, [
                'accommodation_id' => $acc->id,
                'address' => "Kec. {$acc->kecamatan}, {$acc->kabupaten}",
            ]);
        }
    }

    private function simpanMitra(string $nama, string $jenis, string $kab, string $email, array $lain): Partner
    {
        static $urut = 0;
        $urut++;
        $phone = '0852'.str_pad((string) (31000000 + $urut * 104729), 8, '0', STR_PAD_LEFT);

        $user = new User(['name' => $nama, 'email' => $email, 'phone' => $phone, 'password' => 'password']);
        $user->role = User::ROLE_MITRA;
        $user->save();

        return Partner::create($lain + [
            'user_id' => $user->id, 'name' => $nama, 'type' => $jenis, 'phone' => $phone,
            'email' => $email, 'kabupaten' => $kab, 'is_active' => true,
        ]);
    }

    private function pasangKePaket(): void
    {
        foreach (Package::with('destinations', 'accommodation')->get() as $package) {
            $includes = $package->includes;
            $titik = $package->meeting_point;

            // Kendaraan utama (transport dari titik jemput).
            if (Str::contains($includes, ['Transport', 'Driver'], true)) {
                $this->pasang($package, $this->mitra[$this->wilayah($titik)], 1, self::jam($package, 1) ?? '07:00', $titik);
            }

            // Jip 4x4 Bromo: hari saat mengunjungi Bromo, jam pada kegiatan "jip" atau jam pertama hari itu.
            if (Str::contains($includes, 'Jip', true)) {
                $hari = $this->hariDestinasi($package, 'Bromo') ?? 1;
                $jam = self::jam($package, $hari, '/jip|tumpang|penanjakan/i') ?? self::jam($package, $hari) ?? '03:00';
                $this->pasang($package, $this->mitra['jip'], $hari, $jam, $titik && Str::contains($titik, 'Tumpang') ? $titik : 'Titik ganti jip (Tumpang / Cemoro Lawang)');
            }

            // Guide: hanya jika paket menyertakan pemandu.
            if (Str::contains($includes, 'Pemandu', true)) {
                [$kunci, $hari] = $this->guideUntuk($package);
                $jam = self::jam($package, $hari, '/paltuding|pendakian|penanjakan|trekking/i') ?? self::jam($package, $hari) ?? '07:00';
                $lokasi = $kunci === 'guide-ijen' && $this->hariDestinasi($package, 'Ijen') ? 'Paltuding (pos pendakian Ijen)' : $titik;
                $this->pasang($package, $this->mitra[$kunci], $hari, $jam, $lokasi);
            }

            // Penginapan: check-in hari pertama pukul 14.00 (kecuali itinerary menyebut jam check-in).
            if ($package->accommodation_id && isset($this->mitra['inap-'.$package->accommodation_id])) {
                $jam = self::jam($package, 1, '/check-in/i') ?? '14:00';
                $this->pasang($package, $this->mitra['inap-'.$package->accommodation_id], 1, $jam,
                    "{$package->accommodation->kecamatan}, {$package->accommodation->kabupaten}", max(1, $package->duration_nights));
            }
        }
    }

    private function pasang(Package $package, Partner $partner, int $day, string $time, ?string $lokasi, int $nights = 0): void
    {
        $package->partnerAssignments()->create([
            'partner_id' => $partner->id, 'role' => $partner->type, 'day' => $day, 'time' => $time,
            'location' => $lokasi ? Str::limit($lokasi, 150, '') : null, 'nights' => $nights,
            'instructions' => $partner->type === 'guide' && $this->hariDestinasi($package, 'Ijen') ? 'Siapkan masker gas & senter untuk semua peserta.' : null,
        ]);
    }

    private function wilayah(?string $titik): string
    {
        return match (true) {
            Str::contains((string) $titik, ['Banyuwangi', 'Ketapang', 'Bangsring', 'Situbondo', 'Jember'], true) => 'mobil-banyuwangi',
            Str::contains((string) $titik, ['Malang', 'Batu', 'Tumpang'], true) => 'mobil-malang',
            Str::contains((string) $titik, ['Madiun', 'Pacitan', 'Nganjuk', 'Kediri', 'Solo'], true) => 'mobil-mataraman',
            default => 'mobil-surabaya',
        };
    }

    /** @return array{0: string, 1: int} kunci guide & hari bertugas */
    private function guideUntuk(Package $package): array
    {
        if ($hari = $this->hariDestinasi($package, 'Ijen')) {
            return ['guide-ijen', $hari];
        }
        if ($hari = $this->hariDestinasi($package, 'Bromo')) {
            return ['guide-bromo', $hari];
        }
        if ($package->destinations->contains(fn ($d) => in_array($d->kabupaten, ['Banyuwangi', 'Situbondo', 'Bondowoso'], true))) {
            return ['guide-ijen', 1];
        }
        if ($package->destinations->contains(fn ($d) => in_array($d->kabupaten, ['Malang', 'Batu', 'Kota Batu', 'Lumajang'], true))) {
            return ['guide-malang', 1];
        }

        return ['guide-jatim', 1];
    }

    private function hariDestinasi(Package $package, string $kata): ?int
    {
        $d = $package->destinations->first(fn ($d) => Str::contains($d->name, $kata));

        return $d ? (int) $d->pivot->day : null;
    }

    /**
     * Jam pertama di itinerary hari tertentu ("00.30 Penjemputan" -> "00:30").
     * Jika $pola diisi, hanya kegiatan yang cocok dengan pola yang dipakai.
     */
    public static function jam(Package $package, int $hari, ?string $pola = null): ?string
    {
        foreach ($package->itinerary ?? [] as $h) {
            if ((int) ($h['day'] ?? 0) !== $hari) {
                continue;
            }
            foreach ($h['activities'] ?? [] as $kegiatan) {
                if ($pola && ! preg_match($pola, $kegiatan)) {
                    continue;
                }
                if (preg_match('/^(\d{2})\.(\d{2})/', trim($kegiatan), $m)) {
                    return "{$m[1]}:{$m[2]}";
                }
            }
        }

        return null;
    }

    // Tugas untuk pesanan contoh yang sudah terkonfirmasi / selesai.
    private function tugasUntukPesanan(): void
    {
        $dispatcher = app(TaskDispatcher::class);
        $sopir = ['Pak Slamet · N 1471 AB', 'Pak Hendro · P 2283 UK', 'Mas Agus · L 1902 QZ', 'Pak Yanto · AG 1355 RT'];
        $guide = ['Mas Rudi (guide)', 'Mbak Wulan (guide)', 'Pak Teguh (guide)'];

        $orders = Order::whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_DONE])->orderBy('travel_date')->get();
        foreach ($orders as $i => $order) {
            $dispatcher->dispatch($order);

            foreach ($order->partnerTasks()->get() as $j => $task) {
                $catatan = match ($task->role) {
                    'kendaraan' => $sopir[($i + $j) % count($sopir)],
                    'guide' => $guide[($i + $j) % count($guide)],
                    default => null,
                };
                $respon = $order->created_at->copy()->addHours(5);

                if ($order->status === Order::STATUS_DONE) {
                    $task->update(['status' => PartnerTask::STATUS_SELESAI, 'partner_note' => $catatan, 'responded_at' => $respon, 'completed_at' => $task->starts_at->copy()->addHours(8)]);
                } elseif ($i % 4 !== 0) {
                    // Sebagian besar pesanan mendatang sudah diterima mitra; sisanya masih "baru".
                    $task->update(['status' => PartnerTask::STATUS_DITERIMA, 'partner_note' => $catatan, 'responded_at' => $respon]);
                }
            }
        }

        // Satu contoh tugas ditolak, supaya admin melihat alur "alihkan ke mitra lain".
        $tolak = PartnerTask::where('status', PartnerTask::STATUS_BARU)->where('role', 'kendaraan')
            ->where('partner_id', '!=', $this->mitra['jip']->id)->orderBy('starts_at')->first();
        $tolak?->update(['status' => PartnerTask::STATUS_DITOLAK, 'partner_note' => 'Semua armada sudah terpakai rombongan lain di tanggal ini.', 'responded_at' => now()->subHours(3)]);
    }

    /**
     * Pesanan demo mendatang untuk akun mitra-jip, mitra-guide, dan mitra-inap,
     * termasuk dua rombongan open trip di tanggal yang sama (tampil sebagai satu keberangkatan).
     */
    private function pesananDemo(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $tamu = User::where('role', User::ROLE_WISATAWAN)->orderBy('id')->take(4)->get();
        $rencana = [
            ['Open Trip Bromo Sunrise', 3, 6, 'Stasiun Malang', 0],
            ['Open Trip Bromo Sunrise', 6, 4, 'Hotel di Malang', 1],
            ['Ijen Blue Fire Midnight Trip', 4, 2, 'Hotel di kota Banyuwangi', 2],
            ['Bromo & Madakaripura 2D1N dari Surabaya', 5, 3, 'Bandara Juanda', 3],
        ];

        foreach ($rencana as $n => [$namaPaket, $hariLagi, $pax, $jemput, $t]) {
            $package = Package::where('name', $namaPaket)->with('prices')->first();
            $user = $tamu[$t] ?? null;
            if (! $package || ! $user) {
                continue;
            }

            $perPax = $package->priceFor($pax);
            $order = Order::create([
                'code' => 'EJ-'.now()->format('ymd').'-D'.($n + 1).'MT',
                'user_id' => $user->id, 'package_id' => $package->id, 'travel_date' => today()->addDays($hariLagi),
                'pax' => $pax, 'price_per_pax' => $perPax, 'total_price' => $perPax * $pax,
                'contact_name' => $user->name, 'contact_phone' => $user->phone, 'pickup_point' => $jemput,
                'status' => Order::STATUS_CONFIRMED,
            ]);
            $order->payments()->create([
                'type' => 'dp', 'amount' => (int) ceil($perPax * $pax * config('wisata.dp_percent') / 100),
                'proof_photo' => 'bukti-bayar/contoh.png', 'status' => Payment::STATUS_VERIFIED,
                'verified_by' => $admin?->id, 'verified_at' => now()->subHours(2),
            ]);
            app(TaskDispatcher::class)->dispatch($order);
        }
    }
}
