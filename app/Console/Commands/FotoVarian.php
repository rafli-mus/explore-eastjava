<?php

namespace App\Console\Commands;

use App\Support\Foto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Buat varian WebP (800/1600/2400 px) untuk semua foto .jpg di disk public dan public/images/home.
 * Foto tidak pernah diperbesar.
 */
class FotoVarian extends Command
{
    protected $signature = 'foto:varian {--ulang : buat ulang walau varian sudah ada}';

    protected $description = 'Buat varian WebP responsif untuk foto di storage publik';

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $dibuat = 0;
        foreach ($disk->allFiles() as $file) {
            if (str_ends_with($file, '.jpg')) {
                $dibuat += $this->varian(fn () => $disk->get($file), substr($file, 0, -4),
                    fn ($f) => $disk->exists($f), fn ($f, $isi) => $disk->put($f, $isi));
            }
        }
        foreach (glob(public_path('images/home/*.jpg')) as $file) {
            $dibuat += $this->varian(fn () => file_get_contents($file), substr($file, 0, -4),
                'is_file', fn ($f, $isi) => file_put_contents($f, $isi));
        }
        $this->info("{$dibuat} varian WebP dibuat.");

        return self::SUCCESS;
    }

    private function varian(callable $baca, string $base, callable $ada, callable $tulis): int
    {
        $src = null;
        $dibuat = 0;
        foreach (Foto::WIDTHS as $w) {
            if (! $this->option('ulang') && $ada("{$base}-{$w}.webp")) {
                continue;
            }
            $src ??= @imagecreatefromstring($baca()) ?: false;
            if (! $src || imagesx($src) < $w) {
                continue;
            }
            $im = imagescale($src, $w, (int) round(imagesy($src) * $w / imagesx($src)), IMG_BICUBIC);
            ob_start();
            imagewebp($im, null, 80);
            $tulis("{$base}-{$w}.webp", ob_get_clean());
            imagedestroy($im);
            $dibuat++;
        }
        if ($src) {
            imagedestroy($src);
        }

        return $dibuat;
    }
}
