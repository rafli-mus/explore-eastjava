<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PartnerTask;
use App\Models\User;
use App\Notifications\TugasMitraBaru;
use App\Notifications\TugasMitraDibatalkan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\DataMitra;
use Tests\TestCase;

/**
 * Tugas mitra dibuat otomatis saat pembayaran pertama diverifikasi, dan ikut batal saat pesanan dibatalkan.
 */
class TaskDispatchTest extends TestCase
{
    use DataMitra, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
    }

    public function test_verifikasi_pertama_membuat_tugas_per_mitra(): void
    {
        [$package, $mobil, $guide, $inap] = $this->paketLengkap();
        $order = $this->buatPesanan($package);

        $this->verifikasi($this->buatPembayaran($order))->assertRedirect();

        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);
        $tasks = PartnerTask::where('order_id', $order->id)->get();
        $this->assertCount(3, $tasks);
        $this->assertTrue($tasks->every(fn ($t) => $t->status === PartnerTask::STATUS_BARU));
        $this->assertSame(['guide', 'kendaraan', 'penginapan'], $tasks->pluck('role')->sort()->values()->all());
        Notification::assertSentTo($mobil->user, TugasMitraBaru::class);
        Notification::assertSentTo($guide->user, TugasMitraBaru::class);
        Notification::assertSentTo($inap->user, TugasMitraBaru::class);
    }

    public function test_verifikasi_pelunasan_tidak_menduplikasi(): void
    {
        [$package] = $this->paketLengkap();
        $order = $this->buatPesanan($package);
        $admin = $this->buatUser(User::ROLE_ADMIN);

        $this->verifikasi($this->buatPembayaran($order), $admin);
        $this->verifikasi($this->buatPembayaran($order, 'pelunasan'), $admin);

        $this->assertSame(3, PartnerTask::where('order_id', $order->id)->count());
    }

    public function test_paket_tanpa_mitra_tetap_confirmed_dengan_peringatan(): void
    {
        $order = $this->buatPesanan($this->buatPaket());

        $this->verifikasi($this->buatPembayaran($order))->assertSessionHas('warning');

        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);
        $this->assertSame(0, PartnerTask::count());
    }

    public function test_mitra_nonaktif_dilewati(): void
    {
        [$package, $mobil] = $this->paketLengkap();
        $mobil->update(['is_active' => false]);
        $order = $this->buatPesanan($package);

        $response = $this->verifikasi($this->buatPembayaran($order));

        $this->assertSame(2, PartnerTask::where('order_id', $order->id)->count());
        $this->assertStringContainsString('1 mitra nonaktif', session('warning'));
        $response->assertRedirect();
    }

    public function test_admin_batalkan_pesanan_membatalkan_tugas(): void
    {
        [$package, $mobil, $guide, $inap] = $this->paketLengkap();
        $order = $this->buatPesanan($package);
        $admin = $this->buatUser(User::ROLE_ADMIN);
        $this->verifikasi($this->buatPembayaran($order), $admin);

        $tasks = PartnerTask::where('order_id', $order->id)->get()->keyBy('role');
        $tasks['guide']->update(['status' => PartnerTask::STATUS_DITERIMA]);
        $tasks['penginapan']->update(['status' => PartnerTask::STATUS_SELESAI]);

        $this->actingAs($admin)->patch("/admin/orders/{$order->code}/cancel")->assertRedirect();

        $this->assertSame(PartnerTask::STATUS_DIBATALKAN, $tasks['kendaraan']->fresh()->status);
        $this->assertSame(PartnerTask::STATUS_DIBATALKAN, $tasks['guide']->fresh()->status);
        $this->assertSame(PartnerTask::STATUS_SELESAI, $tasks['penginapan']->fresh()->status);
        Notification::assertSentTo($guide->user, TugasMitraDibatalkan::class);
        Notification::assertNotSentTo($inap->user, TugasMitraDibatalkan::class);
    }
}
