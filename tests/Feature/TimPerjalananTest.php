<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PartnerTask;
use App\Services\TaskDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\DataMitra;
use Tests\TestCase;

/**
 * Client melihat "Tim perjalanan Anda" di halaman pesanan, setelah mitra menerima tugas.
 */
class TimPerjalananTest extends TestCase
{
    use DataMitra, RefreshDatabase;

    private Order $order;

    private array $mitra;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        [$package, $mobil, $guide, $inap] = $this->paketLengkap();
        $inap->update(['accommodation_id' => $package->accommodation_id, 'address' => 'Jl. Raya Ijen No. 5, Licin']);
        $this->mitra = compact('mobil', 'guide', 'inap');
        $this->order = $this->buatPesanan($package);
        $this->order->update(['status' => Order::STATUS_CONFIRMED]);
        app(TaskDispatcher::class)->dispatch($this->order);
    }

    private function halaman()
    {
        return $this->actingAs($this->order->user)->get("/pesanan/{$this->order->code}")->assertOk();
    }

    public function test_detail_mitra_muncul_setelah_diterima(): void
    {
        PartnerTask::where('partner_id', $this->mitra['mobil']->id)
            ->update(['status' => PartnerTask::STATUS_DITERIMA, 'partner_note' => 'Pak Slamet · P 1234 AB']);
        PartnerTask::where('partner_id', $this->mitra['inap']->id)->update(['status' => PartnerTask::STATUS_DITERIMA]);

        $this->halaman()
            ->assertSee('Tim perjalanan Anda')
            ->assertSee($this->mitra['mobil']->name)
            ->assertSee('Pak Slamet · P 1234 AB')
            ->assertSee('Hotel Ketapang Indah')
            ->assertSee('Homestay Ijen')
            ->assertSee('Jl. Raya Ijen No. 5, Licin');
    }

    public function test_menunggu_konfirmasi_sebelum_diterima(): void
    {
        $this->halaman()
            ->assertSee('Menunggu konfirmasi mitra')
            ->assertDontSee($this->mitra['guide']->name);
    }

    public function test_tugas_ditolak_tidak_ditampilkan(): void
    {
        PartnerTask::where('partner_id', $this->mitra['guide']->id)
            ->update(['status' => PartnerTask::STATUS_DITOLAK, 'partner_note' => 'Sakit']);

        $this->halaman()->assertDontSee($this->mitra['guide']->name)->assertDontSee('Sakit');
    }

    public function test_e_voucher_memuat_tim_perjalanan(): void
    {
        PartnerTask::where('partner_id', $this->mitra['mobil']->id)->update(['status' => PartnerTask::STATUS_DITERIMA]);

        $this->actingAs($this->order->user)->get("/pesanan/{$this->order->code}/invoice")
            ->assertOk()->assertSee($this->mitra['mobil']->name);
    }
}
