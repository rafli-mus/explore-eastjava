<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataMitra;
use Tests\TestCase;

/**
 * Login diarahkan sesuai peran, dan tiap peran hanya bisa membuka halamannya sendiri.
 */
class MitraAksesTest extends TestCase
{
    use DataMitra, RefreshDatabase;

    public function test_login_mitra_diarahkan_ke_panel_mitra(): void
    {
        $mitra = $this->buatMitra(Partner::TYPE_GUIDE);

        $this->post('/login', ['email' => $mitra->user->email, 'password' => 'password'])
            ->assertRedirect('/mitra');
    }

    public function test_dashboard_umum_mengarahkan_mitra_ke_panel_mitra(): void
    {
        $mitra = $this->buatMitra(Partner::TYPE_GUIDE);

        $this->actingAs($mitra->user)->get('/dashboard')->assertRedirect('/mitra');
    }

    public function test_wisatawan_tidak_bisa_buka_mitra(): void
    {
        $this->actingAs($this->buatUser())->get('/mitra')->assertForbidden();
    }

    public function test_mitra_tidak_bisa_buka_admin(): void
    {
        $mitra = $this->buatMitra(Partner::TYPE_KENDARAAN);

        $this->actingAs($mitra->user)->get('/admin/packages')->assertForbidden();
    }

    public function test_mitra_tidak_bisa_memesan_atau_melihat_daftar_pesanan(): void
    {
        $mitra = $this->buatMitra(Partner::TYPE_KENDARAAN);

        $this->actingAs($mitra->user)->get('/pesanan/baru')->assertForbidden();
        $this->actingAs($mitra->user)->get('/pesanan')->assertForbidden();
    }

    public function test_wisatawan_tetap_ke_dashboard(): void
    {
        $user = $this->buatUser(User::ROLE_WISATAWAN);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
    }
}
