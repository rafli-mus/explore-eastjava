<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Article;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Order;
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
        $hero = Destination::active()->where('slug', 'kawah-ijen')->first()
            ?? Destination::active()->whereNotNull('photo')->first();

        $categories = Category::withCount(['destinations' => fn ($q) => $q->active()->where('is_addon', false)])
            ->orderBy('name')->get();

        $reviews = Review::with(['user', 'package'])->where('rating', '>=', 4)->whereNotNull('comment')
            ->latest()->take(6)->get();

        $stats = [
            'destinations' => Destination::active()->count(),
            'packages' => Package::active()->count(),
            // Angka faktual dari data, bukan klaim jumlah pelanggan/rating.
            'kecamatan' => Destination::active()->where('is_addon', false)->distinct()->count('kecamatan'),
            'accommodations' => Accommodation::count(),
        ];

        // ---- Foto: diambil berurutan per bagian halaman, foto yang sudah dipakai dilewati ----
        $slides = Destination::active()->whereNotNull('photo')
            ->whereIn('slug', ['kawah-ijen', 'pantai-pulau-merah', 'teluk-hijau-green-bay', 'pantai-plengkung-g-land', 'air-terjun-tumpak-sewu', 'taman-gandrung-terakota'])
            ->get()->sortBy(fn ($d) => $d->slug === 'kawah-ijen' ? 0 : 1)->values();
        $slides->each(fn ($d) => $this->claim($d->photo));

        $pool = Destination::active()->with('category')->whereNotNull('photo')->get();

        $bromo = Destination::active()->where('is_addon', true)->orderByRaw('photo IS NULL')->first();
        $this->claim($bromo?->photo);

        $featuredPackages = Package::active()->with(['destinations', 'accommodation'])
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->orderByDesc('is_featured')->orderBy('price')->take(6)->get();
        // Sampul paket: pakai foto paket; kalau sudah tampil, ganti foto destinasi lain di paket itu.
        foreach ($featuredPackages as $package) {
            $options = collect([$package->photo])->merge($package->destinations->pluck('photo'))->filter();
            $free = $options->first(fn ($path) => $this->claim($path))
                // Paket satu destinasi (mis. hanya Ijen): pakai foto lain dari kategori yang sama.
                ?? $this->pick($pool->where('is_addon', false)->whereIn('category_id', $package->destinations->pluck('category_id')), 1)->first()?->photo;
            $package->coverOverride = match (true) {
                ! $free => false,
                $free === $package->photo => null,
                default => Storage::url($free),
            };
        }


        $popular = $this->pick($pool->where('is_addon', false)->where('is_hidden_gem', false), 8);
        $hiddenGems = $this->pick($pool->where('is_hidden_gem', true), 6);

        $categoryPhotos = $categories->mapWithKeys(fn ($c) => [
            $c->id => $this->pick($pool->where('category_id', $c->id), 1)->first()?->photoUrl(),
        ]);

        $bySlugs = fn (array $slugs) => $this->pick($pool->whereIn('slug', $slugs), 1)->first()
            ?? $this->pick($pool->where('is_addon', false)->shuffle(), 1)->first();
        $servicePhotos = collect([
            'open' => ['pantai-bama', 'pantai-wedi-ireng', 'pantai-mustika'],
            'private' => ['air-terjun-jagir', 'agrowisata-kaliklatak'],
            'sewa' => ['taman-nasional-baluran-savana-bekol', 'de-djawatan'],
            'custom' => ['desa-adat-osing-kemiren', 'pantai-boom-marina'],
            'banner' => ['pendakian-gunung-raung', 'pantai-grajagan'],
        ])->map(fn ($slugs) => $bySlugs($slugs)?->photoUrl());

        $articles = Article::published()->with('destination')->latest('published_at')->take(3)->get();
        foreach ($articles as $article) {
            $own = $article->cover ?? $article->destination?->photo;
            if (! $this->claim($own)) {
                $article->coverOverride = $this->pick($pool->where('is_addon', false)->shuffle(), 1)->first()?->photoUrl() ?? false;
            }
        }

        // 4 foto untuk kolase "Kenapa kami" + sisanya untuk galeri geser.
        $gallery = $this->pick($pool->shuffle(), 10);

        // Titik peta petualangan (semua destinasi Banyuwangi), warna per kategori.
        $palette = ['#0b7d73', '#f59e0b', '#2563eb', '#db2777', '#16a34a', '#7c3aed', '#ea580c', '#0891b2', '#64748b'];
        $categoryColors = $categories->values()->mapWithKeys(fn ($c, $i) => [$c->name => $palette[$i % count($palette)]]);
        $mapPoints = Destination::active()->with('category')->where('is_addon', false)->whereNotNull('latitude')->get()
            ->map(fn ($d) => [
                'name' => $d->name,
                'lat' => $d->latitude,
                'lng' => $d->longitude,
                'url' => route('destinasi.show', $d),
                'category' => $d->category->name,
                'color' => $categoryColors[$d->category->name] ?? '#0b7d73',
                'photo' => $d->photoUrl(),
                'ticket' => $d->ticket_price ? 'Rp '.number_format($d->ticket_price, 0, ',', '.') : 'Gratis',
            ])->values();

        // Lokasi cuaca langsung (Open-Meteo, diambil di browser).
        $weatherSpots = [
            ['Kawah Ijen', -8.0583, 114.2420],
            ['Pulau Merah', -8.5970, 114.0250],
            ['Baluran', -7.8460, 114.3720],
            ['Kota Banyuwangi', -8.2190, 114.3690],
        ];

        $startPrices = [
            'open' => (int) Package::active()->where('trip_type', 'open')->min('price'),
            'private' => (int) Package::active()->where('trip_type', 'private')->min('price'),
        ];

        return view('home', compact('hero', 'categories', 'featuredPackages', 'popular', 'hiddenGems', 'bromo', 'reviews', 'stats', 'articles', 'gallery', 'startPrices', 'slides', 'categoryPhotos', 'servicePhotos', 'mapPoints', 'categoryColors', 'weatherSpots'));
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
