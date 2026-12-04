<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;

/**
 * Katalog destinasi untuk publik: daftar (cari, filter, peta) dan detail.
 */
class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::active()->with('category');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('name', 'like', "%{$q}%")
                    ->orWhere('kecamatan', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $request->input('kategori')));
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->input('kecamatan'));
        }

        match ($request->input('jenis')) {
            'populer' => $query->where('is_hidden_gem', false)->where('is_addon', false),
            'tersembunyi' => $query->where('is_hidden_gem', true),
            'luar' => $query->where('is_addon', true),
            default => null,
        };

        if ($request->input('tiket') === 'gratis') {
            $query->where('ticket_price', 0);
        } elseif ($request->input('tiket') === 'murah') {
            $query->where('ticket_price', '<=', 10000);
        }

        match ($request->input('urut')) {
            'termurah' => $query->orderBy('ticket_price'),
            'nama' => $query->orderBy('name'),
            default => $query->orderBy('is_addon')->orderByRaw('photo IS NULL')->orderBy('is_hidden_gem')->orderBy('name'),
        };

        // Data peta: semua hasil filter (tanpa pagination).
        $mapPoints = (clone $query)->get()->filter(fn ($d) => $d->latitude)->map(fn ($d) => [
            'name' => $d->name,
            'lat' => $d->latitude,
            'lng' => $d->longitude,
            'url' => route('destinasi.show', $d),
            'category' => $d->category->name,
        ])->values();

        $destinations = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $kecamatans = Destination::active()->distinct()->orderBy('kecamatan')->pluck('kecamatan');

        return view('destinasi.index', compact('destinations', 'categories', 'kecamatans', 'mapPoints'));
    }

    public function show(Destination $destination)
    {
        abort_unless($destination->is_active, 404);

        $destination->load('category');

        $packages = $destination->packages()->active()->with(['destinations', 'accommodation'])
            ->withAvg('reviews', 'rating')->withCount('reviews')->get();

        // Destinasi terdekat (jarak garis lurus), maksimal 4.
        $nearby = Destination::active()->with('category')->whereKeyNot($destination->id)->get()
            ->map(fn ($d) => tap($d, fn ($d) => $d->distance = $destination->distanceTo($d)))
            ->filter(fn ($d) => $d->distance !== null)
            ->sortBy('distance')->take(4)->values();

        return view('destinasi.show', compact('destination', 'packages', 'nearby'));
    }
}
