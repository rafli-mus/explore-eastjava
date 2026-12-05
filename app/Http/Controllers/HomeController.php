<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Review;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /** Sidik jari foto yang sudah tampil di beranda (supaya satu foto tidak muncul dua kali). */
    private array $used = [];

    // Halaman beranda publik.
    public function __invoke()
    {
        $hero = Destination::active()->where('slug', 'gunung-bromo-lautan-pasir')->first()
            ?? Destination::active()->whereNotNull('photo')->first();

        $categories = Category::withCount(['destinations' => fn ($q) => $q->active()])
            ->orderBy('name')->get();

        $reviews = Review::with(['user', 'package'])->where('rating', '>=', 4)->whereNotNull('comment')
            ->latest()->take(30)->get()->unique('comment')->values(); // teks ulasan tidak kembar

        $stats = [
            'destinations' => Destination::active()->count(),
            'packages' => Package::active()->count(),
            // Angka faktual dari data, bukan klaim jumlah pelanggan/rating.
            'kabupaten' => Destination::active()->distinct()->count('kabupaten'),
            'accommodations' => Accommodation::count(),
        ];

        // ---- Foto: diambil berurutan per bagian halaman, foto yang sudah dipakai dilewati ----
        $slides = Destination::active()->whereNotNull('photo')
            ->whereIn('slug', $slideOrder = ['gunung-bromo-lautan-pasir', 'kawah-ijen', 'air-terjun-tumpak-sewu', 'pantai-papuma', 'pantai-klayar', 'teluk-hijau-green-bay'])
            ->get()->sortBy(fn ($d) => array_search($d->slug, $slideOrder))->values();
        $slides->each(fn ($d) => $this->claim($d->photo));

        $pool = Destination::active()->with('category')->whereNotNull('photo')->get();

        // Sampul paket harus sesuai isi paket: foto paket sendiri, kalau sudah tampil di atas
        // coba foto destinasi lain DI DALAM paket; kalau semua sudah tampil, tetap pakai sampulnya.
        $featuredPackages = Package::active()->with(['destinations', 'accommodation'])
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->orderByDesc('is_featured')->orderBy('price')->take(6)->get();
        foreach ($featuredPackages as $package) {
            $options = collect([$package->photo])->merge($package->destinations->pluck('photo'))->filter();
            $free = $options->first(fn ($path) => $this->claim($path));
            $package->coverOverride = $free && $free !== $package->photo ? Storage::url($free) : null;
        }

        // Sorotan Bromo: titik sunrise Penanjakan (foto berbeda dari slide lautan pasir).
        $bromo = Destination::active()->where('slug', 'penanjakan-1-sunrise-point')->first();
        $this->claim($bromo?->photo);

        // Artikel: foto destinasi yang dibahas; kalau sudah tampil, pakai sampul gradasi.
        $articles = Article::published()->with('destination.category')->latest('published_at')->take(3)->get();
        foreach ($articles as $article) {
            if (! $this->claim($article->cover ?? $article->destination?->photo)) {
                $article->coverOverride = false;
            }
        }

        // Sampul kategori: foto destinasi dari kategori itu sendiri (null = kartu gradasi).
        $categoryPhotos = $categories->mapWithKeys(fn ($c) => [
            $c->id => $this->pick($pool->where('category_id', $c->id), 1)->first()?->photoUrl(),
        ]);

        $popular = $this->pick($pool->where('is_hidden_gem', false), 8);
        $hiddenGems = $this->pick($pool->where('is_hidden_gem', true), 4);

        // Titik peta (semua destinasi wisata alam Jawa Timur), warna per kategori.
        $palette = ['#0b7d73', '#f59e0b', '#2563eb', '#db2777', '#16a34a', '#7c3aed', '#ea580c', '#0891b2', '#64748b'];
        $categoryColors = $categories->values()->mapWithKeys(fn ($c, $i) => [$c->name => $palette[$i % count($palette)]]);
        $mapPoints = Destination::active()->with('category')->whereNotNull('latitude')->get()
            ->map(fn ($d) => [
                'name' => $d->name,
                'lat' => $d->latitude,
                'lng' => $d->longitude,
                'url' => route('destinasi.show', $d),
                'category' => $d->category->name,
                'color' => $categoryColors[$d->category->name] ?? '#0b7d73',
                'photo' => $d->photoUrl(),
                'ticket' => $d->ticket_price ? 'Rp '.number_format($d->ticket_price, 0, ',', '.') : 'Gratis',
                'kabupaten' => $d->kabupaten,
            ])->values();

        // Lokasi cuaca langsung (Open-Meteo, diambil di browser).
        $weatherSpots = [
            ['Bromo', -7.9425, 112.9530],
            ['Kawah Ijen', -8.0583, 114.2420],
            ['Batu, Malang', -7.8700, 112.5240],
            ['Pacitan', -8.2000, 111.1000],
        ];

        // Bola destinasi (bagian setelah hero): semua destinasi sebagai label berwarna kategori.
        // Dinding foto (setelah hero): foto galeri tambahan + foto destinasi yang BELUM tampil
        // di bagian lain beranda. Setiap foto dicek supaya tidak kembar.
        $credits = json_decode((string) @file_get_contents(database_path('data/photo-credits.json')), true) ?: [];
        $bySlug = $pool->keyBy('slug');
        $wall = collect($credits)
            ->filter(fn ($c, $key) => str_starts_with($key, 'galeri/') && isset($bySlug[$c['destination'] ?? '']))
            ->map(fn ($c, $key) => ['path' => $key.'.jpg', 'destination' => $bySlug[$c['destination']]])
            ->merge($pool->map(fn ($d) => ['path' => $d->photo, 'destination' => $d]))
            ->unique(fn ($item) => $item['destination']->id)
            ->filter(fn ($item) => $this->claim($item['path']))
            ->values()
            ->map(fn ($item) => [
                'src' => Storage::url($item['path']),
                'name' => $item['destination']->name,
                'place' => $item['destination']->kabupaten,
                'category' => $item['destination']->category->name,
                'url' => route('destinasi.show', $item['destination']),
            ])
            ->unique('name')->take(5)->values(); // 5 destinasi berbeda untuk grid bento

        // Foto suasana untuk bagian layanan, cara pesan, dll (public/images/home, kredit Commons).
        $scenes = collect(['open-trip', 'private-trip', 'trip-custom', 'cara-pesan', 'kenapa-kami', 'musim'])
            ->mapWithKeys(fn ($key) => [$key => [
                'url' => asset("images/home/{$key}.jpg"),
                'credit' => isset($credits["home/{$key}"]) ? 'Foto: '.$credits["home/{$key}"]['author'].' ('.$credits["home/{$key}"]['license'].'), Wikimedia Commons' : null,
            ]]);

        // Data ringkas semua paket untuk trip finder: JS menghitung jumlah paket yang cocok
        // secara langsung saat pengunjung memilih (aturannya sama dengan filter di PackageController).
        $finderData = Package::active()->with('destinations.category')->get()
            ->map(fn ($p) => [
                'c' => $p->destinations->pluck('category.slug')->unique()->values(),
                'd' => $p->duration_days,
                't' => $p->trip_type,
                'p' => $p->price,
            ]);

        $startPrices = [
            'open' => (int) Package::active()->where('trip_type', 'open')->min('price'),
            'private' => (int) Package::active()->where('trip_type', 'private')->min('price'),
        ];

        return view('home', compact('hero', 'categories', 'featuredPackages', 'popular', 'hiddenGems', 'bromo', 'reviews', 'stats', 'articles', 'startPrices', 'slides', 'categoryPhotos', 'mapPoints', 'categoryColors', 'weatherSpots', 'wall', 'scenes', 'finderData'));
    }

    /** Ambil maksimal $limit destinasi yang fotonya belum tampil, lalu tandai fotonya terpakai. */
    private function pick(Collection $candidates, int $limit): Collection
    {
        $picked = collect();
        foreach ($candidates as $destination) {
            if ($picked->count() >= $limit) {
                break;
            }
            if ($this->claim($destination->photo)) {
                $picked->push($destination);
            }
        }

        return $picked;
    }

    /** Tandai foto sebagai terpakai. False jika foto yang sama (isi file identik) sudah dipakai. */
    private function claim(?string $path): bool
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return false;
        }

        // Dibandingkan per isi file (md5), karena sampul paket adalah salinan foto destinasi.
        $hash = Cache::rememberForever('photo-md5:'.$path.':'.Storage::disk('public')->size($path),
            fn () => md5_file(Storage::disk('public')->path($path)));

        if (isset($this->used[$hash])) {
            return false;
        }

        return $this->used[$hash] = true;
    }
}
