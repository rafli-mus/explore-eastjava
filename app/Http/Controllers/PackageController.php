<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Category;
use App\Models\Package;
use Illuminate\Http\Request;

/**
 * Daftar dan detail paket wisata (publik).
 */
class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::active()->with(['destinations', 'accommodation'])
            ->withAvg('reviews', 'rating')->withCount('reviews');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('name', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%")
                    ->orWhereHas('destinations', fn ($d) => $d->where('name', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('durasi')) {
            $durasi = (int) $request->input('durasi');
            $durasi >= 4 ? $query->where('duration_days', '>=', 4) : $query->where('duration_days', $durasi);
        }

        if ($request->filled('kategori')) {
            $query->whereHas('destinations.category', fn ($c) => $c->where('slug', $request->input('kategori')));
        }

        if (in_array($request->input('tipe'), ['open', 'private'], true)) {
            $query->where('trip_type', $request->input('tipe'));
        }

        if ($request->filled('budget')) {
            $query->where('price', '<=', (int) $request->input('budget'));
        }

        match ($request->input('urut')) {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->orderByDesc('is_featured')->orderBy('duration_days'),
        };

        $packages = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('paket.index', compact('packages', 'categories'));
    }

    public function show(Package $package)
    {
        abort_unless($package->is_active, 404);

        $package->load(['destinations.category', 'accommodation', 'prices'])
            ->loadAvg('reviews', 'rating')->loadCount('reviews');

        $addons = Addon::active()->with('destination')->orderByDesc('price')->get();
        $reviews = $package->reviews()->with('user')->latest()->take(6)->get();

        $others = Package::active()->with('destinations')->whereKeyNot($package->id)
            ->orderByRaw('ABS(duration_days - ?)', [$package->duration_days])->take(3)->get();

        // Destinasi dikelompokkan per hari untuk tampilan itinerary.
        $perDay = $package->destinations->groupBy('pivot.day');

        // Daftar barang bawaan disesuaikan kategori destinasi dalam paket.
        $categoriesInPackage = $package->destinations->pluck('category.name')->unique();
        $bring = collect(['Kartu identitas (KTP/paspor)', 'Obat pribadi & uang tunai secukupnya'])
            ->when($categoriesInPackage->contains('Gunung & Kawah'), fn ($c) => $c->merge(['Jaket tebal, sarung tangan, kupluk', 'Sepatu trekking bersol kuat', 'Surat keterangan sehat (wajib untuk Ijen)']))
            ->when($categoriesInPackage->intersect(['Pantai', 'Pulau & Bawah Laut'])->isNotEmpty(), fn ($c) => $c->merge(['Baju renang & baju ganti', 'Sunblock, topi, kacamata hitam']))
            ->when($categoriesInPackage->intersect(['Air Terjun', 'Hutan & Taman Nasional'])->isNotEmpty(), fn ($c) => $c->merge(['Sandal gunung anti licin', 'Lotion anti nyamuk']))
            ->when($categoriesInPackage->intersect(['Budaya & Desa Wisata', 'Religi & Sejarah'])->isNotEmpty(), fn ($c) => $c->merge(['Pakaian sopan untuk tempat ibadah/desa adat']))
            ->unique()->values();

        return view('paket.show', compact('package', 'addons', 'reviews', 'others', 'perDay', 'bring'));
    }
}
