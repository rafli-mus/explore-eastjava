<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PackagePartner;
use App\Models\Partner;
use Illuminate\Support\Carbon;

/**
 * Menyusun jadwal dan isi pesan tugas untuk mitra.
 * Isi pesan berbeda per peran:
 * - kendaraan  : jam & titik jemput + rute hari itu
 * - guide      : jam & lokasi standby + jadwal hari itu
 * - penginapan : tanggal check-in & check-out
 * Pesan TIDAK pernah memuat harga pesanan.
 */
class TaskMessage
{
    // Tanggal + jam tugas = tanggal berangkat + (hari - 1), jam sesuai penugasan.
    public static function startsAt(Order $order, PackagePartner $a): Carbon
    {
        [$jam, $menit] = array_map('intval', explode(':', $a->time));

        return Carbon::parse($order->travel_date)->startOfDay()
            ->addDays(max(1, $a->day) - 1)
            ->setTime($jam, $menit);
    }

    // Khusus penginapan: check-out jam 12.00 setelah sekian malam.
    public static function endsAt(Order $order, PackagePartner $a): ?Carbon
    {
        if ($a->role !== Partner::TYPE_PENGINAPAN) {
            return null;
        }

        return self::startsAt($order, $a)->startOfDay()->addDays(max(1, $a->nights))->setTime(12, 0);
    }

    // Private trip: kendaraan hari pertama menjemput di titik jemput client (jika diisi).
    // Open trip: semua peserta kumpul di titik kumpul paket.
    public static function location(Order $order, PackagePartner $a): ?string
    {
        $order->loadMissing('package');
        $private = $order->package->trip_type !== 'open';

        if ($private && $a->role === Partner::TYPE_KENDARAAN && $a->day === 1 && filled($order->pickup_point)) {
            return $order->pickup_point;
        }

        return $a->location;
    }

    public static function build(Order $order, PackagePartner $a): string
    {
        $order->loadMissing('package');
        $mulai = self::startsAt($order, $a);
        $lokasi = self::location($order, $a);
        $kontak = "{$order->contact_name} {$order->contact_phone}";
        $baris = [];

        switch ($a->role) {
            case Partner::TYPE_KENDARAAN:
                $baris[] = "Tugas baru {$order->code} · {$order->package->name}";
                $baris[] = 'Jemput: '.self::tanggalJam($mulai);
                if ($lokasi) {
                    $baris[] = "Titik jemput: {$lokasi}";
                }
                $baris[] = "Peserta: {$order->pax} orang · Kontak: {$kontak}";
                if ($kegiatan = self::kegiatanHari($order, $a->day)) {
                    $baris[] = 'Rute: '.implode(' → ', $kegiatan);
                }
                break;

            case Partner::TYPE_GUIDE:
                $baris[] = "Tugas baru {$order->code} · {$order->package->name}";
                $baris[] = 'Standby: '.self::tanggalJam($mulai).($lokasi ? " di {$lokasi}" : '');
                $baris[] = "Peserta: {$order->pax} orang · Kontak rombongan: {$kontak}";
                if ($kegiatan = self::kegiatanHari($order, $a->day)) {
                    $baris[] = 'Jadwal: '.implode(', ', $kegiatan);
                }
                break;

            default: // penginapan
                $selesai = self::endsAt($order, $a);
                $malam = max(1, $a->nights);
                $baris[] = "Reservasi baru {$order->code} · {$order->package->name}";
                $baris[] = "Tamu: {$order->contact_name}, {$order->pax} orang · {$order->contact_phone}";
                $baris[] = 'Check-in: '.self::tanggalJam($mulai, '±')
                    .' · Check-out: '.self::tanggal($selesai)." ({$malam} malam)";
                break;
        }

        if (filled($order->notes)) {
            $baris[] = "Catatan client: {$order->notes}";
        }
        if (filled($a->instructions)) {
            $baris[] = "Catatan admin: {$a->instructions}";
        }

        return implode("\n", $baris);
    }

    // Daftar kegiatan itinerary pada hari tertentu.
    private static function kegiatanHari(Order $order, int $day): array
    {
        foreach ($order->package->itinerary ?? [] as $hari) {
            if ((int) ($hari['day'] ?? 0) === $day) {
                return array_values(array_filter($hari['activities'] ?? []));
            }
        }

        return [];
    }

    private static function tanggal(Carbon $waktu): string
    {
        return $waktu->copy()->locale('id')->translatedFormat('l, j M Y');
    }

    private static function tanggalJam(Carbon $waktu, string $awalan = ''): string
    {
        return self::tanggal($waktu).' pukul '.$awalan.$waktu->format('H.i');
    }
}
