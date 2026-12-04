<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;

/**
 * Galeri foto semua destinasi (beserta kredit fotografer).
 */
class GalleryController extends Controller
{
    public function __invoke(Request $request)
    {
        $photos = Destination::active()->with('category')->whereNotNull('photo')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->input('kategori'))))
            ->orderBy('name')->get();

        return view('galeri', [
            'photos' => $photos,
            'categories' => Category::whereHas('destinations', fn ($q) => $q->whereNotNull('photo'))->orderBy('name')->get(),
        ]);
    }
}
