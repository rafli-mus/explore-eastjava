<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PartnerTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Data contoh: mitra generik, akun demo, mitra pelaksana di setiap paket, dan tugas dengan berbagai status.
 */
class SeederMitraTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_mitra_dan_tugas(): void
    {
        Storage::fake('public');
        $this->seed();

        foreach (['mitra-jip@eastjava.test', 'mitra-guide@eastjava.test', 'mitra-inap@eastjava.test'] as $email) {
            $user = User::where('email', $email)->first();
            $this->assertNotNull($user, $email);
            $this->assertTrue($user->isMitra());
            $this->assertTrue($user->partner->tasks()->whereIn('status', ['baru', 'diterima'])->exists(), "$email punya tugas aktif");
        }

        foreach (Package::active()->with('partnerAssignments')->get() as $package) {
            $this->assertNotEmpty($package->partnerAssignments, "{$package->name} punya mitra");
            $punyaGuide = $package->partnerAssignments->contains('role', 'guide');
            $this->assertSame(str_contains($package->includes, 'Pemandu'), $punyaGuide, "{$package->name}: guide sesuai includes");
            $this->assertSame((bool) $package->accommodation_id, $package->partnerAssignments->contains('role', 'penginapan'), "{$package->name}: penginapan");
        }

        foreach (['baru', 'diterima', 'ditolak', 'selesai'] as $status) {
            $this->assertTrue(PartnerTask::where('status', $status)->exists(), "ada tugas $status");
        }
    }

    public function test_seeder_membuat_akun_pemilik_client_dan_mitra_uji(): void
    {
        Storage::fake('public');
        $this->seed();

        foreach ([
            ['raflimusthofa9@gmail.com', 'admin123', 'admin', '/dashboard'],
            ['client@eastjava.test', 'client123', 'wisatawan', '/dashboard'],
            ['mitra@eastjava.test', 'mitra123', 'mitra', '/mitra'],
        ] as [$email, $sandi, $role, $tujuan]) {
            $this->assertSame($role, User::where('email', $email)->value('role'), $email);
            $this->post('/login', ['email' => $email, 'password' => $sandi])->assertRedirect($tujuan);
            $this->post('/logout');
        }
        $this->assertNotNull(User::where('email', 'mitra@eastjava.test')->first()->partner, 'akun mitra punya data mitra');
    }
}
