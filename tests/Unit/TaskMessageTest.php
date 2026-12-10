<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\Package;
use App\Models\PackagePartner;
use App\Models\Partner;
use App\Models\User;
use App\Services\TaskMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Isi pesan tugas mitra berbeda per peran: kendaraan, guide, penginapan.
 */
class TaskMessageTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $package = Package::create([
            'name' => 'Ijen 2D1N', 'slug' => 'ijen-2d1n', 'trip_type' => 'private',
            'duration_days' => 2, 'duration_nights' => 1, 'price' => 900000, 'min_pax' => 2, 'max_pax' => 10,
            'summary' => 'Ringkas', 'description' => 'Deskripsi', 'includes' => 'Transport', 'is_active' => true,
            'itinerary' => [
                ['day' => 1, 'title' => 'Berangkat', 'activities' => ['00.30 Penjemputan di Malang', '02.30 Ganti jip di Tumpang', '04.30 Sunrise Penanjakan']],
                ['day' => 2, 'title' => 'Ijen', 'activities' => ['01.30 Tiba di Paltuding', '03.30 Blue fire', '05.30 Sunrise']],
            ],
        ]);

        $client = User::create(['name' => 'Budi', 'email' => 'budi@test.test', 'password' => 'password']);
        $this->order = Order::create([
            'code' => 'EJ-2412-0007', 'user_id' => $client->id, 'package_id' => $package->id,
            'travel_date' => '2026-12-14', 'pax' => 4, 'price_per_pax' => 900000, 'total_price' => 3600000,
            'contact_name' => 'Budi Santoso', 'contact_phone' => '081234567890', 'pickup_point' => 'Hotel Tugu Malang',
        ]);
    }

    private function penugasan(string $role, int $day, string $time, int $nights = 0, ?string $location = null): PackagePartner
    {
        $user = User::create(['name' => 'Mitra', 'email' => $role.$day.'@test.test', 'password' => 'password']);
        $partner = Partner::create(['user_id' => $user->id, 'name' => 'Mitra '.$role, 'type' => $role, 'phone' => '0812', 'kabupaten' => 'Malang']);

        return PackagePartner::create([
            'package_id' => $this->order->package_id, 'partner_id' => $partner->id, 'role' => $role,
            'day' => $day, 'time' => $time, 'nights' => $nights, 'location' => $location,
        ]);
    }

    public function test_starts_at_hari_kedua(): void
    {
        $a = $this->penugasan('guide', 2, '03:30');

        $this->assertSame('2026-12-15 03:30:00', TaskMessage::startsAt($this->order, $a)->format('Y-m-d H:i:s'));
    }

    public function test_ends_at_penginapan_dua_malam(): void
    {
        $inap = $this->penugasan('penginapan', 1, '14:00', 2);
        $mobil = $this->penugasan('kendaraan', 1, '00:30');

        $this->assertSame('2026-12-16 12:00:00', TaskMessage::endsAt($this->order, $inap)->format('Y-m-d H:i:s'));
        $this->assertNull(TaskMessage::endsAt($this->order, $mobil));
    }

    public function test_pesan_kendaraan(): void
    {
        $pesan = TaskMessage::build($this->order, $this->penugasan('kendaraan', 1, '00:30', 0, 'Stasiun Malang'));

        $this->assertStringContainsString('Jemput: Senin, 14 Des 2026 pukul 00.30', $pesan);
        $this->assertStringContainsString('Titik jemput: Hotel Tugu Malang', $pesan);
        $this->assertStringContainsString('Peserta: 4 orang', $pesan);
        $this->assertStringContainsString('Rute: ', $pesan);
        $this->assertStringNotContainsString('Rp', $pesan);
    }

    public function test_open_trip_memakai_titik_kumpul_paket_bukan_titik_jemput_pribadi(): void
    {
        $this->order->package->update(['trip_type' => 'open']);
        $this->order->unsetRelation('package');

        $pesan = TaskMessage::build($this->order, $this->penugasan('kendaraan', 1, '01:30', 0, 'Tumpang, Malang'));

        $this->assertStringContainsString('Titik jemput: Tumpang, Malang', $pesan);
        $this->assertStringNotContainsString('Hotel Tugu Malang', $pesan);
    }

    public function test_pesan_guide(): void
    {
        $pesan = TaskMessage::build($this->order, $this->penugasan('guide', 2, '01:30', 0, 'Paltuding'));

        $this->assertStringContainsString('Standby: Selasa, 15 Des 2026 pukul 01.30 di Paltuding', $pesan);
        $this->assertStringContainsString('Jadwal: ', $pesan);
    }

    public function test_pesan_penginapan(): void
    {
        $pesan = TaskMessage::build($this->order, $this->penugasan('penginapan', 1, '14:00', 2));

        $this->assertStringContainsString('Check-in: ', $pesan);
        $this->assertStringContainsString('Check-out: ', $pesan);
        $this->assertStringContainsString('(2 malam)', $pesan);
        $this->assertStringNotContainsString('Rute', $pesan);
    }
}
