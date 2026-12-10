<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Partner;
use App\Models\PartnerTask;
use App\Models\User;
use App\Notifications\TugasDitolakMitra;
use App\Services\TaskDispatcher;
use Illuminate\Support\Facades\Notification;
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

    /** Pesanan terkonfirmasi beserta tugasnya; mengembalikan [order, mobil, guide, inap]. */
    private function pesananDenganTugas(int $pax = 4, string $tanggal = '+10 days', ?Package $package = null): array
    {
        [$p, $mobil, $guide, $inap] = $package ? [$package, null, null, null] : $this->paketLengkap();
        $order = $this->buatPesanan($p, $pax, $tanggal);
        $order->update(['status' => 'confirmed']);
        app(TaskDispatcher::class)->dispatch($order);

        return [$order, $mobil, $guide, $inap];
    }

    private function tugas(Partner $partner): PartnerTask
    {
        return PartnerTask::where('partner_id', $partner->id)->firstOrFail();
    }

    public function test_mitra_melihat_tugasnya_sendiri(): void
    {
        [$order, $mobil] = $this->pesananDenganTugas();

        $this->actingAs($mobil->user)->get('/mitra/tugas/'.$this->tugas($mobil)->id)
            ->assertOk()->assertSee($order->code)->assertSee('Titik jemput: Hotel Ketapang Indah');
        $this->actingAs($mobil->user)->get('/mitra/tugas')->assertOk()->assertSee($order->code);
    }

    public function test_mitra_lain_dapat_403(): void
    {
        [, $mobil, $guide] = $this->pesananDenganTugas();

        $this->actingAs($guide->user)->get('/mitra/tugas/'.$this->tugas($mobil)->id)->assertForbidden();
        $this->actingAs($guide->user)->patch('/mitra/tugas/'.$this->tugas($mobil)->id.'/terima')->assertForbidden();
    }

    public function test_terima_tugas_menyimpan_catatan(): void
    {
        [, $mobil] = $this->pesananDenganTugas();
        $task = $this->tugas($mobil);

        $this->actingAs($mobil->user)->patch("/mitra/tugas/{$task->id}/terima", ['partner_note' => 'Sopir Pak Slamet, P 1234 AB'])
            ->assertRedirect();

        $task->refresh();
        $this->assertSame(PartnerTask::STATUS_DITERIMA, $task->status);
        $this->assertSame('Sopir Pak Slamet, P 1234 AB', $task->partner_note);
        $this->assertNotNull($task->responded_at);
    }

    public function test_tolak_wajib_alasan(): void
    {
        Notification::fake();
        [, $mobil] = $this->pesananDenganTugas();
        $admin = $this->buatUser(User::ROLE_ADMIN);
        $task = $this->tugas($mobil);

        $this->actingAs($mobil->user)->patch("/mitra/tugas/{$task->id}/tolak", [])->assertSessionHasErrors('partner_note');
        $this->assertSame(PartnerTask::STATUS_BARU, $task->fresh()->status);

        $this->actingAs($mobil->user)->patch("/mitra/tugas/{$task->id}/tolak", ['partner_note' => 'Armada penuh tanggal itu'])->assertRedirect();
        $this->assertSame(PartnerTask::STATUS_DITOLAK, $task->fresh()->status);
        Notification::assertSentTo($admin, TugasDitolakMitra::class);
    }

    public function test_tidak_bisa_merespons_tugas_dibatalkan(): void
    {
        [, $mobil] = $this->pesananDenganTugas();
        $task = $this->tugas($mobil);
        $task->update(['status' => PartnerTask::STATUS_DIBATALKAN]);

        $this->actingAs($mobil->user)->patch("/mitra/tugas/{$task->id}/terima")->assertForbidden();
    }

    public function test_selesai_hanya_setelah_diterima_dan_waktunya_tiba(): void
    {
        [, $mobil] = $this->pesananDenganTugas(4, '-1 day');
        $task = $this->tugas($mobil);

        $this->actingAs($mobil->user)->patch("/mitra/tugas/{$task->id}/selesai")->assertForbidden();
        $task->update(['status' => PartnerTask::STATUS_DITERIMA]);
        $this->actingAs($mobil->user)->patch("/mitra/tugas/{$task->id}/selesai")->assertRedirect();
        $this->assertSame(PartnerTask::STATUS_SELESAI, $task->fresh()->status);
    }

    public function test_dashboard_mengelompokkan_open_trip(): void
    {
        $package = $this->buatPaket('open');
        $mobil = $this->buatMitra(Partner::TYPE_KENDARAAN);
        $this->pasang($package, $mobil, 1, '13:00');
        $this->pesananDenganTugas(3, '+5 days', $package);
        $this->pesananDenganTugas(4, '+5 days', $package);

        $response = $this->actingAs($mobil->user)->get('/mitra')->assertOk();
        $response->assertSee('7 orang');
        $response->assertSee('2 rombongan');
    }

    public function test_halaman_mitra_tidak_memuat_harga(): void
    {
        [, $mobil] = $this->pesananDenganTugas();

        $this->actingAs($mobil->user)->get('/mitra')->assertDontSee('Rp');
        $this->actingAs($mobil->user)->get('/mitra/tugas/'.$this->tugas($mobil)->id)->assertDontSee('Rp');
    }
}
