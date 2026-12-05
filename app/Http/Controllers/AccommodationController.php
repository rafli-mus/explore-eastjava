<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use Illuminate\Http\Request;

/**
 * Daftar penginapan mitra yang dipakai di paket (publik).
 */
class AccommodationController extends Controller
{
    public function index(Request $request)
    {
        $query = Accommodation::active()->withCount(['packages' => fn ($q) => $q->active()]);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('name', 'like', "%{$q}%")->orWhere('kecamatan', 'like', "%{$q}%");
            });
        }

        if ($request->filled('tipe')) {
            $query->where('type', $request->input('tipe'));
        }

        if ($request->filled('budget')) {
            $query->where('price_per_night', '<=', (int) $request->input('budget'));
        }

        $query->orderBy('price_per_night', $request->input('urut') === 'termahal' ? 'desc' : 'asc');

        $accommodations = $query->with(['packages' => fn ($q) => $q->active()->select('id', 'name', 'slug', 'accommodation_id')])
            ->get(); // semua tampil (tanpa halaman)

        return view('penginapan.index', ['accommodations' => $accommodations, 'types' => Accommodation::TYPES]);
    }
}
