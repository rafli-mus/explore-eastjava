<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Addon;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Message;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Alur utama: lihat paket -> pesan (harga bertingkat + add-on) -> bayar DP -> admin verifikasi.
 */
class WisataFlowTest extends TestCase
{
    use RefreshDatabase;

    private Package $package;

    private Addon $bromo;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $category = Category::create(['name' => 'Gunung & Kawah', 'slug' => 'gunung-kawah']);
        $ijen = Destination::create([
            'category_id' => $category->id, 'name' => 'Kawah Ijen', 'slug' => 'kawah-ijen', 'kecamatan' => 'Licin',
            'kabupaten' => 'Banyuwangi', 'description' => 'Kawah dengan api biru yang terkenal di seluruh dunia.', 'ticket_price' => 5000,
            'latitude' => -8.058, 'longitude' => 114.242, 'is_hidden_gem' => false, 'is_addon' => false, 'is_active' => true,
        ]);
        $hotel = Accommodation::create([
            'name' => 'Homestay Ijen', 'slug' => 'homestay-ijen', 'type' => 'homestay', 'kecamatan' => 'Licin',
            'kabupaten' => 'Banyuwangi', 'price_per_night' => 200000, 'is_active' => true,
        ]);

        $this->package = Package::create([
            'name' => 'Ijen 2D1N', 'slug' => 'ijen-2d1n', 'trip_type' => 'private', 'accommodation_id' => $hotel->id,
            'duration_days' => 2, 'duration_nights' => 1, 'price' => 900000, 'min_pax' => 2, 'max_pax' => 10,
            'summary' => 'Ringkas', 'description' => 'Deskripsi paket', 'includes' => "Transport\nTiket", 'is_active' => true,
        ]);
        $this->package->destinations()->attach($ijen->id, ['day' => 2]);
        $this->package->prices()->createMany([
            ['min_pax' => 2, 'price' => 1200000],
            ['min_pax' => 4, 'price' => 1000000],
            ['min_pax' => 6, 'price' => 900000],
        ]);

        $this->bromo = Addon::create(['name' => 'Ekstensi Bromo', 'price' => 950000, 'unit' => 'orang', 'is_active' => true]);
    }

    private function wisatawan(): User
    {
        return User::factory()->create(['role' => User::ROLE_WISATAWAN, 'phone' => '081234567890']);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        return $admin;
    }

    public function test_halaman_publik_bisa_dibuka(): void
    {
        foreach (['/', '/destinasi', '/destinasi/kawah-ijen', '/paket', '/paket/ijen-2d1n', '/penginapan', '/sewa-mobil', '/galeri', '/artikel', '/kontak'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pesanan_memakai_harga_bertingkat_dan_addon(): void
    {
        $user = $this->wisatawan();

        $response = $this->actingAs($user)->post('/pesanan', [
            'package_id' => $this->package->id,
            'travel_date' => today()->addDays(10)->toDateString(),
            'pax' => 4,
            'addons' => [$this->bromo->id],
            'contact_name' => 'Budi',
            'contact_phone' => '081234567890',
            'pickup_point' => 'Stasiun Ketapang',
            // Harga dari browser diabaikan, server menghitung sendiri.
            'total_price' => 1,
        ]);

        $order = Order::first();
        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame(1000000, $order->price_per_pax);            // tier 4+ orang
        $this->assertSame(4 * 950000, $order->addons_total);           // add-on per orang
        $this->assertSame(4 * 1000000 + 4 * 950000, $order->total_price);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
    }

    public function test_validasi_tanggal_dan_jumlah_peserta(): void
    {
        $this->actingAs($this->wisatawan())->post('/pesanan', [
            'package_id' => $this->package->id,
            'travel_date' => today()->toDateString(), // terlalu mepet
            'pax' => 20,                               // melebihi max_pax
            'contact_name' => 'Budi',
            'contact_phone' => '12345',
            'pickup_point' => 'Kota',
        ])->assertSessionHasErrors(['travel_date', 'contact_phone']);

        // Jumlah peserta di luar batas paket (dicek setelah aturan dasar lolos).
        $this->actingAs($this->wisatawan())->post('/pesanan', [
            'package_id' => $this->package->id,
            'travel_date' => today()->addDays(10)->toDateString(),
            'pax' => 20,
            'contact_name' => 'Budi',
            'contact_phone' => '081234567890',
            'pickup_point' => 'Kota',
        ])->assertSessionHasErrors(['pax']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_bayar_dp_lalu_admin_verifikasi_mengonfirmasi_pesanan(): void
    {
        $user = $this->wisatawan();
        $order = Order::create([
            'code' => 'EJ-TEST-0001', 'user_id' => $user->id, 'package_id' => $this->package->id,
            'travel_date' => today()->addDays(10), 'pax' => 2, 'price_per_pax' => 1200000, 'addons_total' => 0,
            'total_price' => 2400000, 'contact_name' => 'Budi', 'contact_phone' => '081234567890',
            'pickup_point' => 'Kota', 'status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($user)->post("/pesanan/{$order->code}/bayar", [
            'type' => 'dp',
            'proof_photo' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $payment = Payment::first();
        $this->assertSame(720000, $payment->amount); // 30% dari 2,4 jt
        Storage::disk('public')->assertExists($payment->proof_photo);

        $this->actingAs($this->admin())->patch("/admin/payments/{$payment->id}/verify")->assertRedirect();
        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);
    }

    public function test_wisatawan_tidak_bisa_melihat_pesanan_orang_lain_dan_halaman_admin(): void
    {
        $owner = $this->wisatawan();
        $order = Order::create([
            'code' => 'EJ-TEST-0002', 'user_id' => $owner->id, 'package_id' => $this->package->id,
            'travel_date' => today()->addDays(10), 'pax' => 2, 'price_per_pax' => 1200000, 'addons_total' => 0,
            'total_price' => 2400000, 'contact_name' => 'A', 'contact_phone' => '081234567890', 'pickup_point' => 'Kota',
            'status' => Order::STATUS_PENDING,
        ]);
        $other = User::factory()->create(['role' => User::ROLE_WISATAWAN]);

        $this->actingAs($other)->get("/pesanan/{$order->code}")->assertForbidden();
        $this->actingAs($other)->get('/admin/packages')->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/pesanan/baru?paket=ijen-2d1n')->assertRedirect(route('login'));
    }

    public function test_admin_membuat_paket_dengan_destinasi_per_hari_dan_tier(): void
    {
        $ijen = Destination::first();

        $this->actingAs($this->admin())->post('/admin/packages', [
            'name' => 'Open Trip Ijen', 'trip_type' => 'open', 'schedule' => 'Setiap hari',
            'duration_days' => 1, 'duration_nights' => 0, 'price' => 250000, 'min_pax' => 1, 'max_pax' => 20,
            'summary' => 'Hemat', 'description' => 'Open trip Ijen', 'includes' => 'Tiket',
            'days' => [$ijen->id => 1], 'is_active' => 1,
            'tier_pax' => ['', ''], 'tier_price' => ['', ''],
            'photo' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirect(route('admin.packages.index'));

        $package = Package::where('slug', 'open-trip-ijen')->first();
        $this->assertTrue($package->isOpenTrip());
        $this->assertSame(1, $package->destinations()->first()->pivot->day);
        $this->assertSame(250000, $package->priceFor(3));
    }

    public function test_form_kontak_sewa_mobil_wajib_pilih_mobil(): void
    {
        $vehicle = Vehicle::create(['name' => 'Avanza', 'slug' => 'avanza', 'type' => 'mpv', 'capacity' => 6, 'price_per_day' => 550000, 'is_active' => true]);

        $this->post('/kontak', ['name' => 'Rina', 'phone' => '081234567890', 'subject' => 'sewa', 'body' => 'Mau sewa 2 hari ya'])
            ->assertSessionHasErrors(['vehicle_id', 'date_needed']);

        $this->post('/kontak', [
            'name' => 'Rina', 'phone' => '081234567890', 'subject' => 'sewa', 'vehicle_id' => $vehicle->id,
            'date_needed' => today()->addDays(3)->toDateString(), 'body' => 'Mau sewa 2 hari ya',
        ])->assertRedirect();

        $this->assertSame(1, Message::count());
    }
}
