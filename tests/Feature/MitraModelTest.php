<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/**
 * Peran mitra: user mitra punya data usaha (partner) dan paket punya daftar mitra pelaksana.
 */
class MitraModelTest extends TestCase
{
    use RefreshDatabase;

    private function buatMitra(string $type, string $email): Partner
    {
        $user = new User(['name' => 'Mitra '.$type, 'email' => $email, 'phone' => '081200000099', 'password' => 'password']);
        $user->role = User::ROLE_MITRA;
        $user->save();

        return Partner::create([
            'user_id' => $user->id, 'name' => 'Usaha '.$type, 'type' => $type,
            'phone' => '081200000099', 'kabupaten' => 'Banyuwangi',
        ]);
    }

    public function test_user_mitra_punya_partner_dan_gate_mitra(): void
    {
        $partner = $this->buatMitra('guide', 'guide@test.test');
        $user = $partner->user;

        $admin = new User(['name' => 'Admin', 'email' => 'admin@test.test', 'password' => 'password']);
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $this->assertTrue($user->isMitra());
        $this->assertSame('guide', $user->partner->type);
        $this->assertTrue(Gate::forUser($user)->allows('mitra'));
        $this->assertFalse(Gate::forUser($admin)->allows('mitra'));
    }

    public function test_paket_punya_penugasan_urut_hari_jam(): void
    {
        $package = Package::create([
            'name' => 'Ijen 2D1N', 'slug' => 'ijen-2d1n', 'trip_type' => 'private',
            'duration_days' => 2, 'duration_nights' => 1, 'price' => 900000, 'min_pax' => 2, 'max_pax' => 10,
            'summary' => 'Ringkas', 'description' => 'Deskripsi', 'includes' => 'Transport', 'is_active' => true,
        ]);
        $guide = $this->buatMitra('guide', 'g@test.test');
        $mobil = $this->buatMitra('kendaraan', 'k@test.test');

        $package->partnerAssignments()->create(['partner_id' => $guide->id, 'role' => 'guide', 'day' => 2, 'time' => '03:30']);
        $package->partnerAssignments()->create(['partner_id' => $mobil->id, 'role' => 'kendaraan', 'day' => 1, 'time' => '14:00']);

        $this->assertSame([1, 2], $package->fresh()->partnerAssignments->pluck('day')->all());
    }
}
