<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
                    ->orWhere('kabupaten', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $request->input('kategori')));
        }

        if ($request->filled('kabupaten')) {
            $query->where('kabupaten', $request->input('kabupaten'));
        }

        match ($request->input('jenis')) {
            'populer' => $query->where('is_hidden_gem', false),
            'tersembunyi' => $query->where('is_hidden_gem', true),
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
            default => $query->orderByRaw('photo IS NULL')->orderBy('is_hidden_gem')->orderBy('name'),
        };

        // Data peta Google Maps: semua hasil filter (tanpa pagination), warna per kategori.
        $palette = ['#0b7d73', '#f59e0b', '#2563eb', '#db2777', '#16a34a', '#7c3aed', '#ea580c', '#0891b2', '#64748b'];
        $colors = Category::orderBy('name')->pluck('name')->values()->mapWithKeys(fn ($name, $i) => [$name => $palette[$i % count($palette)]]);
        $mapPoints = (clone $query)->get()->filter(fn ($d) => $d->latitude)->map(fn ($d) => [
            'name' => $d->name,
            'lat' => $d->latitude,
            'lng' => $d->longitude,
            'url' => route('destinasi.show', $d),
            'category' => $d->category->name,
            'photo' => $d->photoUrl(),
            'ticket' => $d->ticket_price ? 'Rp '.number_format($d->ticket_price, 0, ',', '.') : 'Gratis',
            'kabupaten' => $d->kabupaten,
            'color' => $colors[$d->category->name] ?? '#0b7d73',
        ])->values();

        $destinations = $query->get(); // semua tampil (tanpa halaman)
        $categories = Category::withCount(['destinations' => fn ($d) => $d->active()])->orderBy('name')->get();
        $kabupatens = Destination::active()->distinct()->orderBy('kabupaten')->pluck('kabupaten');

        // Foto pembuka halaman: panorama Pantai Papuma (foto galeri, kredit Wikimedia Commons).
        $credits = json_decode((string) @file_get_contents(database_path('data/photo-credits.json')), true) ?: [];
        $credit = $credits['galeri/pantai-papuma-2'] ?? null;
        $heroPhoto = [
            'src' => Storage::url('galeri/pantai-papuma-2.jpg'),
            'place' => 'Pantai Papuma, Jember',
            'credit' => $credit ? 'Foto: '.$credit['author'].' ('.$credit['license'].'), Wikimedia Commons' : null,
        ];

        return view('destinasi.index', compact('destinations', 'categories', 'kabupatens', 'mapPoints', 'heroPhoto'));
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
