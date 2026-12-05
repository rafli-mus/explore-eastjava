<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Galeri foto semua destinasi (beserta kredit fotografer).
 * Selain foto utama destinasi, beberapa destinasi punya foto tambahan (storage/galeri/{slug}-{n}.jpg).
 */
class GalleryController extends Controller
{
    public function __invoke(Request $request)
    {
        $destinations = Destination::active()->with('category')->whereNotNull('photo')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->input('kategori'))))
            ->orderBy('name')->get();

        $credits = json_decode((string) @file_get_contents(database_path('data/photo-credits.json')), true) ?: [];

        // Satu item per foto: foto utama dulu, lalu foto tambahan destinasi yang sama.
        $photos = collect();
        foreach ($destinations as $d) {
            $photos->push(['destination' => $d, 'src' => $d->photoUrl(), 'credit' => $d->photo_credit]);
            foreach ($credits as $key => $c) {
                if (($c['destination'] ?? null) === $d->slug && str_starts_with($key, 'galeri/')
                    && Storage::disk('public')->exists($key.'.jpg')) {
                    $photos->push(['destination' => $d, 'src' => Storage::url($key.'.jpg'), 'credit' => "{$c['author']} ({$c['license']}) via Wikimedia Commons"]);
                }
            }
        }

        // Urutan diselang-seling supaya foto destinasi yang sama tidak berdempetan.
        $photos = $photos->sortBy(fn ($p, $i) => [$photos->where('destination.id', $p['destination']->id)->keys()->search($i), $p['destination']->name])->values();

        return view('galeri', [
            'photos' => $photos,
            'categories' => Category::whereHas('destinations', fn ($q) => $q->whereNotNull('photo'))->orderBy('name')->get(),
        ]);
    }
}
