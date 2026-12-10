<?php

namespace Tests\Concerns;

use App\Models\Accommodation;
use App\Models\Order;
use App\Models\Package;
use App\Models\PackagePartner;
use App\Models\Partner;
use App\Models\Payment;
use App\Models\User;

/**
 * Pembantu test alur mitra: membuat paket, mitra, pesanan, dan pembayaran.
 */
trait DataMitra
{
    private int $urutanEmail = 0;

    protected function buatUser(string $role = User::ROLE_WISATAWAN, ?string $email = null): User
    {
        $user = new User([
            'name' => ucfirst($role).' '.(++$this->urutanEmail),
            'email' => $email ?? $role.$this->urutanEmail.'@test.test',
            'phone' => '0812000000'.str_pad((string) $this->urutanEmail, 2, '0', STR_PAD_LEFT),
            'password' => 'password',
        ]);
        $user->role = $role;
        $user->save();

        return $user;
    }

    protected function buatPaket(string $tripType = 'private'): Package
    {
        $hotel = Accommodation::create([
            'name' => 'Homestay Ijen', 'slug' => 'homestay-ijen-'.uniqid(), 'type' => 'homestay', 'kecamatan' => 'Licin',
            'kabupaten' => 'Banyuwangi', 'price_per_night' => 200000, 'is_active' => true,
        ]);

        return Package::create([
            'name' => 'Ijen 2D1N', 'slug' => 'ijen-2d1n-'.uniqid(), 'trip_type' => $tripType, 'accommodation_id' => $hotel->id,
            'duration_days' => 2, 'duration_nights' => 1, 'price' => 900000, 'min_pax' => 1, 'max_pax' => 15,
            'summary' => 'Ringkas', 'description' => 'Deskripsi paket', 'includes' => "Transport\nPemandu lokal", 'is_active' => true,
            'meeting_point' => 'Stasiun Banyuwangi Kota',
            'itinerary' => [
                ['day' => 1, 'title' => 'Berangkat', 'activities' => ['13.00 Penjemputan', '16.00 Check-in homestay']],
                ['day' => 2, 'title' => 'Ijen', 'activities' => ['01.30 Paltuding', '05.30 Sunrise']],
            ],
        ]);
    }

    protected function buatMitra(string $type, bool $aktif = true): Partner
    {
        $user = $this->buatUser(User::ROLE_MITRA);

        return Partner::create([
            'user_id' => $user->id, 'name' => 'Mitra '.$type.' '.$user->id, 'type' => $type, 'phone' => $user->phone,
            'kabupaten' => 'Banyuwangi', 'is_active' => $aktif,
        ]);
    }

    protected function pasang(Package $package, Partner $partner, int $day = 1, string $time = '13:00', int $nights = 0): PackagePartner
    {
        return $package->partnerAssignments()->create([
            'partner_id' => $partner->id, 'role' => $partner->type, 'day' => $day, 'time' => $time,
            'nights' => $nights, 'location' => 'Paltuding',
        ]);
    }

    /** Paket lengkap: kendaraan, guide, penginapan. */
    protected function paketLengkap(): array
    {
        $package = $this->buatPaket();
        $mobil = $this->buatMitra(Partner::TYPE_KENDARAAN);
        $guide = $this->buatMitra(Partner::TYPE_GUIDE);
        $inap = $this->buatMitra(Partner::TYPE_PENGINAPAN);
        $this->pasang($package, $mobil, 1, '13:00');
        $this->pasang($package, $guide, 2, '01:30');
        $this->pasang($package, $inap, 1, '16:00', 1);

        return [$package, $mobil, $guide, $inap];
    }

    protected function buatPesanan(Package $package, int $pax = 4, string $tanggal = '+10 days', ?User $client = null): Order
    {
        $client ??= $this->buatUser();

        return Order::create([
            'code' => Order::generateCode(), 'user_id' => $client->id, 'package_id' => $package->id,
            'travel_date' => now()->modify($tanggal)->toDateString(), 'pax' => $pax, 'price_per_pax' => 900000,
            'total_price' => 900000 * $pax, 'contact_name' => 'Budi Santoso', 'contact_phone' => '081234567890',
            'pickup_point' => 'Hotel Ketapang Indah',
        ]);
    }

    protected function buatPembayaran(Order $order, string $type = 'dp', ?int $amount = null): Payment
    {
        return $order->payments()->create([
            'type' => $type, 'amount' => $amount ?? (int) ($order->total_price / 2), 'proof_photo' => 'bukti-bayar/x.jpg',
        ]);
    }

    protected function verifikasi(Payment $payment, ?User $admin = null)
    {
        return $this->actingAs($admin ?? $this->buatUser(User::ROLE_ADMIN))
            ->patch("/admin/payments/{$payment->id}/verify");
    }
}
