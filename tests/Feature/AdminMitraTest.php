<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Partner;
use App\Models\PartnerTask;
use App\Models\User;
use App\Notifications\TugasMitraBaru;
use App\Services\TaskDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\DataMitra;
use Tests\TestCase;

/**
 * Admin mengelola mitra, memasang mitra pelaksana di paket, dan mengalihkan tugas yang ditolak.
 */
class AdminMitraTest extends TestCase
{
    use DataMitra, RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = $this->buatUser(User::ROLE_ADMIN);
    }

    private function dataMitra(array $ubah = []): array
    {
        return $ubah + [
            'name' => 'Jip Bromo Sejahtera', 'type' => 'kendaraan', 'phone' => '081233344455', 'kabupaten' => 'Probolinggo',
            'email' => 'jip@mitra.test', 'password' => 'rahasia123', 'vehicle_info' => 'Jip 4x4, 3 unit', 'is_active' => '1',
        ];
    }

    public function test_admin_membuat_mitra_beserta_akun(): void
    {
        $this->actingAs($this->admin)->post('/admin/partners', $this->dataMitra())
            ->assertRedirect('/admin/partners')->assertSessionHasNoErrors();

        $user = User::where('email', 'jip@mitra.test')->firstOrFail();
        $this->assertTrue($user->isMitra());
        $this->assertSame('Jip Bromo Sejahtera', $user->partner->name);

        auth()->logout();
        $this->post('/login', ['email' => 'jip@mitra.test', 'password' => 'rahasia123'])->assertRedirect('/mitra');
    }

    public function test_penginapan_wajib_terhubung_akomodasi(): void
    {
        $this->actingAs($this->admin)->post('/admin/partners', $this->dataMitra(['type' => 'penginapan']))
            ->assertSessionHasErrors('accommodation_id');

        $hotel = Accommodation::create([
            'name' => 'Homestay Ijen', 'slug' => 'homestay-ijen', 'type' => 'homestay', 'kecamatan' => 'Licin',
            'kabupaten' => 'Banyuwangi', 'price_per_night' => 200000, 'is_active' => true,
        ]);
        $this->actingAs($this->admin)->post('/admin/partners', $this->dataMitra(['type' => 'penginapan', 'accommodation_id' => $hotel->id]))
            ->assertSessionHasNoErrors();
    }

    public function test_admin_mengubah_mitra_tanpa_mengganti_password(): void
    {
        $mitra = $this->buatMitra(Partner::TYPE_GUIDE);

        $this->actingAs($this->admin)->put("/admin/partners/{$mitra->id}", $this->dataMitra([
            'type' => 'guide', 'name' => 'Guide Ijen Baru', 'email' => $mitra->user->email, 'password' => '',
        ]))->assertSessionHasNoErrors();

        $this->assertSame('Guide Ijen Baru', $mitra->fresh()->name);
    }

    public function test_form_paket_menyimpan_mitra_pelaksana(): void
    {
        $package = $this->buatPaket();
        $mobil = $this->buatMitra(Partner::TYPE_KENDARAAN);
        $guide = $this->buatMitra(Partner::TYPE_GUIDE);

        $this->actingAs($this->admin)->put("/admin/packages/{$package->slug}/mitra", ['partners' => [
            ['partner_id' => $mobil->id, 'role' => 'kendaraan', 'day' => 1, 'time' => '13:00', 'location' => 'Stasiun Banyuwangi', 'nights' => 0],
            ['partner_id' => $guide->id, 'role' => 'guide', 'day' => 2, 'time' => '01:30', 'location' => 'Paltuding', 'nights' => 0],
        ]])->assertSessionHasNoErrors();

        $rows = $package->fresh()->partnerAssignments;
        $this->assertCount(2, $rows);
        $this->assertSame(2, $rows[1]->day);
        $this->assertStringStartsWith('01:30', $rows[1]->time);

        // Kirim ulang tanpa guide: baris guide terhapus.
        $this->actingAs($this->admin)->put("/admin/packages/{$package->slug}/mitra", ['partners' => [
            ['partner_id' => $mobil->id, 'role' => 'kendaraan', 'day' => 1, 'time' => '13:00', 'nights' => 0],
        ]]);
        $this->assertCount(1, $package->fresh()->partnerAssignments);
    }

    public function test_role_harus_sesuai_tipe_mitra(): void
    {
        $package = $this->buatPaket();
        $guide = $this->buatMitra(Partner::TYPE_GUIDE);

        $this->actingAs($this->admin)->put("/admin/packages/{$package->slug}/mitra", ['partners' => [
            ['partner_id' => $guide->id, 'role' => 'kendaraan', 'day' => 1, 'time' => '13:00', 'nights' => 0],
        ]])->assertSessionHasErrors('partners.0.role');
    }

    public function test_hari_tidak_boleh_melebihi_durasi(): void
    {
        $package = $this->buatPaket(); // 2 hari
        $mobil = $this->buatMitra(Partner::TYPE_KENDARAAN);

        $this->actingAs($this->admin)->put("/admin/packages/{$package->slug}/mitra", ['partners' => [
            ['partner_id' => $mobil->id, 'role' => 'kendaraan', 'day' => 3, 'time' => '13:00', 'nights' => 0],
        ]])->assertSessionHasErrors('partners.0.day');
    }

    public function test_alihkan_tugas_ditolak(): void
    {
        Notification::fake();
        [$package, $mobil] = $this->paketLengkap();
        $order = $this->buatPesanan($package);
        $order->update(['status' => 'confirmed']);
        app(TaskDispatcher::class)->dispatch($order);
        $lama = PartnerTask::where('partner_id', $mobil->id)->firstOrFail();
        $lama->update(['status' => PartnerTask::STATUS_DITOLAK, 'partner_note' => 'Penuh']);
        $pengganti = $this->buatMitra(Partner::TYPE_KENDARAAN);

        $this->actingAs($this->admin)->post("/admin/tugas/{$lama->id}/alihkan", ['partner_id' => $pengganti->id])
            ->assertSessionHasNoErrors()->assertRedirect();

        $baru = PartnerTask::where('partner_id', $pengganti->id)->firstOrFail();
        $this->assertSame(PartnerTask::STATUS_BARU, $baru->status);
        $this->assertEquals($lama->starts_at, $baru->starts_at);
        $this->assertSame(PartnerTask::STATUS_DITOLAK, $lama->fresh()->status);
        Notification::assertSentTo($pengganti->user, TugasMitraBaru::class);
    }

    public function test_alihkan_ke_tipe_berbeda_ditolak(): void
    {
        Notification::fake();
        [$package, $mobil, $guide] = $this->paketLengkap();
        $order = $this->buatPesanan($package);
        $order->update(['status' => 'confirmed']);
        app(TaskDispatcher::class)->dispatch($order);
        $lama = PartnerTask::where('partner_id', $mobil->id)->firstOrFail();
        $lama->update(['status' => PartnerTask::STATUS_DITOLAK]);

        $this->actingAs($this->admin)->post("/admin/tugas/{$lama->id}/alihkan", ['partner_id' => $guide->id])
            ->assertSessionHasErrors('partner_id');
    }

    public function test_admin_melihat_status_tugas_di_detail_pesanan(): void
    {
        Notification::fake();
        [$package, $mobil] = $this->paketLengkap();
        $order = $this->buatPesanan($package);
        $order->update(['status' => 'confirmed']);
        app(TaskDispatcher::class)->dispatch($order);

        $this->actingAs($this->admin)->get("/pesanan/{$order->code}")
            ->assertOk()->assertSee('Tugas mitra')->assertSee($mobil->name)->assertSee('wa.me/62');
    }

    public function test_mitra_tidak_bisa_kelola_mitra(): void
    {
        $mitra = $this->buatMitra(Partner::TYPE_GUIDE);

        $this->actingAs($mitra->user)->get('/admin/partners')->assertForbidden();
    }

    public function test_akun_mitra_dikelola_lewat_menu_mitra_bukan_pengguna(): void
    {
        $mitra = $this->buatMitra(Partner::TYPE_GUIDE);

        $this->actingAs($this->admin)->get("/admin/users/{$mitra->user->id}/edit")
            ->assertRedirect("/admin/partners/{$mitra->id}/edit");
        $this->actingAs($this->admin)->put("/admin/users/{$mitra->user->id}", [
            'name' => 'X', 'email' => $mitra->user->email, 'role' => 'wisatawan',
        ])->assertRedirect("/admin/partners/{$mitra->id}/edit");

        $this->assertTrue($mitra->user->fresh()->isMitra());
    }

    public function test_halaman_admin_mitra_dan_edit_paket_tampil(): void
    {
        [$package, $mobil] = $this->paketLengkap();

        $this->actingAs($this->admin)->get('/admin/partners')->assertOk()->assertSee($mobil->name);
        $this->actingAs($this->admin)->get('/admin/partners/create')->assertOk();
        $this->actingAs($this->admin)->get("/admin/partners/{$mobil->id}/edit")->assertOk()->assertSee($mobil->user->email);
        $this->actingAs($this->admin)->get("/admin/packages/{$package->slug}/edit")
            ->assertOk()->assertSee('Mitra pelaksana')->assertSee($mobil->name);
    }

    public function test_dashboard_admin_menampilkan_tugas_ditolak(): void
    {
        Notification::fake();
        [$package, $mobil] = $this->paketLengkap();
        $order = $this->buatPesanan($package);
        $order->update(['status' => 'confirmed']);
        app(TaskDispatcher::class)->dispatch($order);
        PartnerTask::where('partner_id', $mobil->id)->update(['status' => PartnerTask::STATUS_DITOLAK, 'partner_note' => 'Penuh']);

        $this->actingAs($this->admin)->get('/dashboard')->assertOk()
            ->assertSee('Tugas mitra perlu perhatian')->assertSee($order->code);
    }
}
