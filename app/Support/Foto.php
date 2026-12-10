<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Varian WebP foto di disk public: {nama}-{lebar}.webp untuk lebar 800, 1600, 2400.
 * Dibuat oleh perintah `php artisan foto:varian`; srcset() hanya menulis varian yang benar-benar ada.
 */
class Foto
{
    public const WIDTHS = [800, 1600, 2400];

    private static ?array $credits = null;

    /** Kredit foto Commons untuk kunci photo-credits.json (mis. "paket/{slug}"), atau null. */
    public static function kredit(string $key): ?string
    {
        self::$credits ??= json_decode((string) @file_get_contents(database_path('data/photo-credits.json')), true) ?: [];
        $c = self::$credits[$key] ?? null;

        return $c ? "Foto: {$c['author']} ({$c['license']}) via Wikimedia Commons" : null;
    }

    /** URL foto (/storage/...jpg) -> "url-800.webp 800w, url-1600.webp 1600w, ..." atau '' jika tidak ada varian. */
    public static function srcset(?string $url): string
    {
        if (! $url || ! str_ends_with($url, '.jpg')) {
            return '';
        }

        // Foto di storage publik (destinasi, paket, ...) atau foto statis di public/images.
        $storage = rtrim(Storage::url(''), '/').'/';
        $images = rtrim(asset('images'), '/').'/';
        if (str_starts_with($url, $storage)) {
            $path = substr($url, strlen($storage), -4);
            $exists = fn ($f) => Storage::disk('public')->exists($f);
            $toUrl = fn ($f) => Storage::url($f);
        } elseif (str_starts_with($url, $images)) {
            $path = substr($url, strlen($images), -4);
            $exists = fn ($f) => is_file(public_path('images/'.$f));
            $toUrl = fn ($f) => asset('images/'.$f);
        } else {
            return '';
        }

        return collect(self::WIDTHS)
            ->filter(fn ($w) => $exists("{$path}-{$w}.webp"))
            ->map(fn ($w) => $toUrl("{$path}-{$w}.webp")." {$w}w")
            ->join(', ');
    }
}
