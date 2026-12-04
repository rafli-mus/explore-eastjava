<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Review;
use Illuminate\Http\Request;

/**
 * Moderasi ulasan wisatawan (lihat, cari, hapus ulasan tidak pantas).
 */
class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'package', 'order']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('comment', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('package_id')) {
            $query->where('package_id', $request->input('package_id'));
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->input('rating'));
        }

        return view('admin.reviews.index', [
            'reviews' => $query->latest()->paginate(10)->withQueryString(),
            'packages' => Package::orderBy('name')->get(['id', 'name']),
            'average' => Review::avg('rating'),
        ]);
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }
}
