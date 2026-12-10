<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Harga mengikuti pasar (Desember 2026): bulat ke Rp5.000, private trip makin murah per orang
 * saat peserta bertambah dengan selisih seperti pasar (2 orang ±2x harga rombongan 6 orang).
 */
class HargaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_harga_paket_bulat_5000_dan_tier_menurun(): void
    {
        foreach (Package::with('prices')->get() as $package) {
            $this->assertSame(0, $package->price % 5000, $package->name);
            $harga = $package->prices->sortBy('min_pax')->pluck('price')->all();
            foreach ($harga as $i => $h) {
                $this->assertSame(0, $h % 5000, $package->name);
                if ($i > 0) {
                    $this->assertLessThan($harga[$i - 1], $h, $package->name.' harga turun saat peserta naik');
                }
            }
            if ($package->trip_type === 'private') {
                $enam = $package->priceFor(6);
                $this->assertEqualsWithDelta(2.0, $package->priceFor(2) / $enam, 0.05, $package->name.': 2 pax ±2x');
            }
        }
    }

    public function test_harga_sesuai_pasar_untuk_paket_acuan(): void
    {
        $harga = fn (string $nama) => Package::where('name', $nama)->firstOrFail()->priceFor(6);

        // Acuan pasar (lihat docs/sumber-harga.md).
        $this->assertSame(325000, Package::where('name', 'Open Trip Bromo Sunrise')->first()->price);
        $this->assertSame(250000, Package::where('name', 'Open Trip Kawah Ijen Blue Fire')->first()->price);
        $this->assertSame(1750000, $harga('Overland Bromo–Ijen 3D2N'));
        $this->assertSame(1550000, $harga('Trekking Ranu Kumbolo 2D1N'));
        $this->assertSame(1150000, Addon::where('name', 'like', 'Ojek/Troli%')->first()->price);
    }

    public function test_halaman_paket_menyebut_harga_perkiraan(): void
    {
        $package = Package::active()->first();

        $this->get('/paket')->assertSee('dicek Desember 2026');
        $this->get("/paket/{$package->slug}")->assertSee('dicek Desember 2026');
    }
}
