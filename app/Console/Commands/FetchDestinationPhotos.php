<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Mengunduh foto destinasi dari Wikimedia Commons (lisensi bebas: CC / public domain)
 * beserta nama fotografer & lisensinya, untuk dipakai seeder.
 *
 * Jalankan: php artisan wisata:foto           (hanya yang belum punya foto)
 *           php artisan wisata:foto --fresh   (unduh ulang semua)
 *
 * Hasil: database/data/photos/{slug}.jpg + database/data/photo-credits.json
 */
class FetchDestinationPhotos extends Command
{
    protected $signature = 'wisata:foto {--fresh : Unduh ulang semua foto}';

    protected $description = 'Unduh foto destinasi berlisensi bebas (Wikimedia Commons & Openverse), tanpa foto kembar';

    private const ALLOWED_LICENSES = ['cc by', 'cc-by', 'cc by-sa', 'cc-by-sa', 'cc0', 'public domain', 'pd'];

    // Kata pada judul file yang biasanya bukan foto pemandangan (papan nama, peta, logo, dll).
    private const BAD_WORDS = ['papan', 'sign', 'map', 'peta', 'logo', 'poster', 'diagram', 'stamp', 'banner', 'gapura', 'board', 'plang', 'tiket', 'ticket'];

    // Kueri cadangan per kategori, dipakai jika pencarian nama destinasi tidak menemukan foto.
    private const CATEGORY_QUERIES = [
        'Gunung & Kawah' => ['Ijen volcano', 'East Java volcano landscape', 'Raung mountain'],
        'Pantai' => ['Banyuwangi beach', 'East Java beach', 'Java beach sunset', 'Indonesia tropical beach'],
        'Pulau & Bawah Laut' => ['Bali Strait island', 'Indonesia snorkeling coral reef', 'Menjangan island'],
        'Air Terjun' => ['East Java waterfall', 'Java waterfall forest', 'Indonesia waterfall'],
        'Hutan & Taman Nasional' => ['Banyuwangi forest', 'Java rainforest', 'Alas Purwo forest', 'Indonesia national park forest'],
        'Budaya & Desa Wisata' => ['Banyuwangi Gandrung dance', 'Osing Banyuwangi', 'Java village traditional house', 'Banyuwangi festival'],
        'Agrowisata & Kopi' => ['Java coffee plantation', 'Indonesia coffee farm', 'East Java plantation'],
        'Religi & Sejarah' => ['Banyuwangi temple', 'Banyuwangi mosque', 'East Java heritage', 'Java Hindu temple'],
        'Kota & Rekreasi' => ['Banyuwangi city', 'Banyuwangi harbour', 'Muncar fishing boats', 'Java fishing harbor boats'],
    ];

    /** @var array<string, bool> hash isi file yang sudah dipakai, supaya tidak ada foto kembar */
    private array $usedHashes = [];

    /** @var array<string, bool> URL sumber yang sudah dipakai */
    private array $usedSources = [];

    public function handle(): int
    {
        $dir = database_path('data/photos');
        $creditsFile = database_path('data/photo-credits.json');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $credits = is_file($creditsFile) ? json_decode(file_get_contents($creditsFile), true) : [];
        $destinations = require database_path('data/destinations.php');

        // Catat foto yang sudah ada agar foto baru tidak kembar dengannya.
        foreach (glob("{$dir}/*.jpg") as $file) {
            $this->usedHashes[md5_file($file)] = true;
        }
        foreach ($credits as $credit) {
            $this->usedSources[$credit['source']] = true;
        }

        foreach ($destinations as $d) {
            $slug = Str::slug($d['name']);
            $target = "{$dir}/{$slug}.jpg";

            if (! $this->option('fresh') && is_file($target)) {
                continue;
            }

            // Urutan pencarian: kueri khusus -> nama destinasi -> nama + Banyuwangi -> kueri kategori.
            $queries = array_values(array_unique(array_filter([
                $d['commons'] ?? null,
                $this->cleanName($d['name']),
                $this->cleanName($d['name']).' '.($d['kabupaten'] ?? 'Banyuwangi'),
                ...(self::CATEGORY_QUERIES[$d['category']] ?? []),
            ])));

            $saved = false;
            foreach ($queries as $query) {
                foreach ([...$this->searchCommons($query), ...$this->searchOpenverse($query)] as $photo) {
                    if (isset($this->usedSources[$photo['page']]) || Str::contains(Str::lower($photo['title']), self::BAD_WORDS)) {
                        continue;
                    }

                    $image = $this->http()->timeout(60)->get($photo['url']);
                    if (! $image->successful() || strlen($image->body()) < 30000) {
                        continue;
                    }

                    $hash = md5($image->body());
                    if (isset($this->usedHashes[$hash])) {
                        continue;
                    }

                    file_put_contents($target, $image->body());
                    $this->usedHashes[$hash] = true;
                    $this->usedSources[$photo['page']] = true;
                    $credits[$slug] = [
                        'title' => $photo['title'],
                        'author' => $photo['author'],
                        'license' => $photo['license'],
                        'source' => $photo['page'],
                    ];
                    $this->info("  ✓ {$d['name']}  ←  {$photo['title']}  [{$query}]");
                    $saved = true;
                    sleep(1);
                    break 2;
                }
            }

            if (! $saved) {
                $this->warn("  - {$d['name']}: tidak ada foto yang cocok");
            }
        }

        ksort($credits);
        file_put_contents($creditsFile, json_encode($credits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        $this->newLine();
        $this->info(count($credits).' foto tersimpan di database/data/photos');

        return self::SUCCESS;
    }

    // "Pantai Sukamade (Konservasi Penyu)" -> "Pantai Sukamade"
    private function cleanName(string $name): string
    {
        return trim(preg_replace('/\s*\(.*?\)\s*/', ' ', $name));
    }

    /**
     * Kandidat foto dari Wikimedia Commons: JPG, cukup besar, landscape, berlisensi bebas.
     *
     * @return array<int, array{title:string, url:string, page:string, author:string, license:string}>
     */
    private function searchCommons(string $query): array
    {
        $response = $this->http()->timeout(30)->get('https://commons.wikimedia.org/w/api.php', [
            'action' => 'query',
            'format' => 'json',
            'generator' => 'search',
            'gsrnamespace' => 6,
            'gsrsearch' => $query.' filetype:bitmap',
            'gsrlimit' => 20,
            'prop' => 'imageinfo',
            'iiprop' => 'url|size|mime|extmetadata',
            'iiurlwidth' => 1400,
            'iiextmetadatafilter' => 'Artist|LicenseShortName',
        ]);

        return collect($response->json('query.pages', []))->sortBy('index')
            ->map(function ($page) {
                $info = $page['imageinfo'][0] ?? null;
                if (! $info || $info['mime'] !== 'image/jpeg' || $info['width'] < 900 || $info['width'] < $info['height'] * 1.1) {
                    return null;
                }
                $license = strtolower($info['extmetadata']['LicenseShortName']['value'] ?? '');
                if (! Str::contains($license, self::ALLOWED_LICENSES)) {
                    return null;
                }

                return [
                    'title' => Str::of($page['title'])->after('File:')->beforeLast('.')->replace('_', ' ')->toString(),
                    'url' => $info['thumburl'] ?? $info['url'],
                    'page' => $info['descriptionurl'] ?? 'https://commons.wikimedia.org/wiki/'.rawurlencode($page['title']),
                    'author' => trim(html_entity_decode(strip_tags($info['extmetadata']['Artist']['value'] ?? 'Tidak diketahui'))),
                    'license' => $info['extmetadata']['LicenseShortName']['value'] ?? '',
                ];
            })
            ->filter()->values()->all();
    }

    /**
     * Kandidat foto dari Openverse (kumpulan foto berlisensi CC, termasuk dari Flickr).
     *
     * @return array<int, array{title:string, url:string, page:string, author:string, license:string}>
     */
    private function searchOpenverse(string $query): array
    {
        $response = $this->http()->timeout(30)->get('https://api.openverse.org/v1/images/', [
            'q' => $query,
            'license' => 'by,by-sa,cc0,pdm',
            'aspect_ratio' => 'wide',
            'size' => 'large',
            'page_size' => 15,
        ]);

        return collect($response->json('results', []))
            ->filter(fn ($r) => ($r['width'] ?? 0) >= 900 && in_array(strtolower(pathinfo(parse_url($r['url'] ?? '', PHP_URL_PATH), PATHINFO_EXTENSION)), ['jpg', 'jpeg'], true))
            ->map(fn ($r) => [
                'title' => $r['title'] ?? 'Tanpa judul',
                'url' => $r['url'],
                'page' => $r['foreign_landing_url'] ?? $r['url'],
                'author' => $r['creator'] ?? 'Tidak diketahui',
                'license' => strtoupper('CC '.$r['license'].' '.($r['license_version'] ?? '')),
            ])
            ->values()->all();
    }

    // Klien HTTP yang otomatis mencoba ulang (dengan jeda makin lama) jika server sedang membatasi akses.
    private function http(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::withUserAgent($this->userAgent())
            ->retry(5, fn (int $attempt) => $attempt * 8000, fn ($e) => in_array($e->response?->status(), [429, 503], true), throw: false);
    }

    private function userAgent(): string
    {
        return 'WisataBanyuwangiStudentProject/1.0 (educational; Laravel)';
    }
}
