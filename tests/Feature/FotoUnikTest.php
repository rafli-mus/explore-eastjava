<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Aturan foto: satu file foto hanya dipakai oleh satu hal (destinasi, paket, penginapan, artikel, galeri),
 * tidak ada file kembar, semua HD, dan semua punya kredit Wikimedia Commons.
 */
class FotoUnikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_setiap_item_punya_foto_sendiri(): void
    {
        $paths = collect()
            ->merge(Destination::pluck('photo'))
            ->merge(Package::pluck('photo'))
            ->merge(Accommodation::pluck('photo'))
            ->merge(Article::pluck('cover'))
            ->merge(collect(Storage::disk('public')->files('galeri')));

        // Destinasi wajib berfoto. Paket/penginapan/artikel tanpa foto unik yang cocok memakai sampul gradasi,
        // bukan foto pinjaman (aturan jujur: lebih baik tanpa foto daripada foto kembar/salah tempat).
        $this->assertNotContains(null, Destination::pluck('photo')->all(), 'ada destinasi tanpa foto');
        $kembar = $paths->filter()->countBy()->filter(fn ($n) => $n > 1);
        $this->assertEmpty($kembar, 'path dipakai >1 kali: '.$kembar->keys()->join(', '));
    }

    public function test_sampul_tidak_meminjam_foto_destinasi(): void
    {
        $package = Package::with('destinations')->first();
        $package->photo = null;
        $this->assertNull($package->coverUrl(), 'paket tanpa foto sendiri memakai sampul gradasi');

        $article = Article::whereNotNull('destination_id')->first();
        $article->cover = null;
        $this->assertNull($article->coverUrl(), 'artikel tanpa sampul sendiri memakai sampul gradasi');

        // Beranda: sampul paket yang tampil tidak boleh sama dengan foto lain di halaman itu.
        $html = $this->get('/')->getContent();
        preg_match_all('#src="[^"]*/storage/([^"]+\.jpg)"#', $html, $m);
        $kembar = collect($m[1])->countBy()->filter(fn ($n) => $n > 1);
        $this->assertEmpty($kembar, 'foto tampil dua kali di beranda: '.$kembar->keys()->join(', '));
    }

    public function test_kredit_foto_paket_dan_penginapan_tampil(): void
    {
        $credits = json_decode(file_get_contents(database_path('data/photo-credits.json')), true);

        $package = Package::active()->whereNotNull('photo')->first();
        $c = $credits['paket/'.$package->slug];
        $this->get("/paket/{$package->slug}")->assertSee($c['author'])->assertSee($c['license']);

        $acc = Accommodation::whereNotNull('photo')->first();
        $this->get('/penginapan')->assertSee($credits['penginapan/'.$acc->slug]['author']);
    }

    public function test_tidak_ada_file_foto_kembar(): void
    {
        $hash = collect(Storage::disk('public')->allFiles())
            ->filter(fn ($f) => str_ends_with($f, '.jpg'))
            ->mapWithKeys(fn ($f) => [$f => md5(Storage::disk('public')->get($f))])
            ->merge(collect(glob(public_path('images/home/*.jpg')))->mapWithKeys(fn ($f) => [$f => md5_file($f)]));

        $kembar = $hash->duplicates();
        $this->assertEmpty($kembar, 'file kembar: '.$kembar->keys()->join(', '));
    }

    public function test_foto_memenuhi_lebar_minimum(): void
    {
        $min = ['destinasi' => 1600, 'paket' => 1920, 'penginapan' => 1600, 'artikel' => 1920, 'galeri' => 1600];
        // Foto destinasi yang file aslinya di Wikimedia Commons memang lebih kecil dari 1600 px dan belum ada
        // pengganti yang cocok (dicek Desember 2026). Tetap dipakai: lebih baik foto asli lokasi daripada foto lain.
        $resolusiAsliMaksimal = [
            'destinasi/air-terjun-kapas-biru.jpg', 'destinasi/bangsring-underwater.jpg', 'destinasi/gili-ketapang.jpg',
            'destinasi/goa-tetes.jpg', 'destinasi/pantai-ngagelan.jpg', 'destinasi/pantai-wedi-ireng.jpg',
            'destinasi/pulau-tabuhan.jpg', 'destinasi/taman-nasional-meru-betiri.jpg',
        ];
        $kecil = [];
        foreach ($min as $folder => $lebar) {
            foreach (Storage::disk('public')->files($folder) as $f) {
                if (! str_ends_with($f, '.jpg') || in_array($f, $resolusiAsliMaksimal, true)) {
                    continue;
                }
                [$w] = getimagesizefromstring(Storage::disk('public')->get($f));
                if ($w < $lebar) {
                    $kecil[] = "$f ({$w}px < {$lebar})";
                }
            }
        }
        foreach (glob(public_path('images/home/*.jpg')) as $f) {
            if (getimagesize($f)[0] < 1600) {
                $kecil[] = basename($f);
            }
        }
        $this->assertEmpty($kecil, 'foto belum HD: '.implode(', ', $kecil));
    }

    public function test_setiap_foto_punya_kredit(): void
    {
        $credits = json_decode(file_get_contents(database_path('data/photo-credits.json')), true);
        $tanpa = [];
        foreach (['paket', 'penginapan', 'artikel', 'galeri'] as $folder) {
            foreach (Storage::disk('public')->files($folder) as $f) {
                if (str_ends_with($f, '.jpg') && ! isset($credits[$folder.'/'.pathinfo($f, PATHINFO_FILENAME)])) {
                    $tanpa[] = $f;
                }
            }
        }
        foreach (Storage::disk('public')->files('destinasi') as $f) {
            if (! isset($credits[pathinfo($f, PATHINFO_FILENAME)])) {
                $tanpa[] = $f;
            }
        }
        $this->assertEmpty($tanpa, 'tanpa kredit: '.implode(', ', $tanpa));
    }
}
