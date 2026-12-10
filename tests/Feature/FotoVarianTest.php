<?php

namespace Tests\Feature;

use App\Support\Foto;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Varian WebP (800/1600/2400 px) supaya HP memuat foto kecil yang tajam, layar besar memuat foto HD. */
class FotoVarianTest extends TestCase
{
    private function jpg(string $path, int $w, int $h): void
    {
        $im = imagecreatetruecolor($w, $h);
        ob_start();
        imagejpeg($im);
        Storage::disk('public')->put($path, ob_get_clean());
    }

    public function test_perintah_membuat_varian_webp_tanpa_memperbesar(): void
    {
        Storage::fake('public');
        $this->jpg('destinasi/besar.jpg', 2400, 1600);
        $this->jpg('paket/kecil.jpg', 1000, 600);

        $this->artisan('foto:varian')->assertSuccessful();

        $disk = Storage::disk('public');
        foreach ([800, 1600, 2400] as $w) {
            $this->assertTrue($disk->exists("destinasi/besar-{$w}.webp"), "besar-{$w}");
            $this->assertSame($w, getimagesizefromstring($disk->get("destinasi/besar-{$w}.webp"))[0]);
        }
        $this->assertTrue($disk->exists('paket/kecil-800.webp'));
        $this->assertFalse($disk->exists('paket/kecil-1600.webp'), 'tidak boleh memperbesar foto');
    }

    public function test_srcset_hanya_memuat_varian_yang_ada(): void
    {
        Storage::fake('public');
        $this->jpg('destinasi/a.jpg', 2400, 1600);
        $this->artisan('foto:varian');

        $srcset = Foto::srcset(Storage::url('destinasi/a.jpg'));
        $this->assertStringContainsString('a-800.webp 800w', $srcset);
        $this->assertStringContainsString('a-2400.webp 2400w', $srcset);
        $this->assertSame('', Foto::srcset(Storage::url('destinasi/tidak-ada.jpg')));
        $this->assertSame('', Foto::srcset(null));
        $this->assertSame('', Foto::srcset('https://contoh.test/luar.jpg'));
    }

    public function test_komponen_foto_menulis_srcset_dan_sizes(): void
    {
        Storage::fake('public');
        $this->jpg('destinasi/b.jpg', 1700, 1000);
        $this->artisan('foto:varian');

        $html = Blade::render('<x-foto :src="$src" alt="Bromo" sizes="100vw" class="size-full" />', ['src' => Storage::url('destinasi/b.jpg')]);

        $this->assertStringContainsString('srcset="', $html);
        $this->assertStringContainsString('b-1600.webp 1600w', $html);
        $this->assertStringContainsString('sizes="100vw"', $html);
        $this->assertStringContainsString('alt="Bromo"', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('decoding="async"', $html);
    }
}
