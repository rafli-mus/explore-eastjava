<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

/**
 * Artikel & tips wisata (publik).
 */
class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::published()->with(['author', 'destination']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(fn ($b) => $b->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%"));
        }

        // Semua artikel tampil sekaligus (tanpa nomor halaman).
        return view('artikel.index', ['articles' => $query->latest('published_at')->get()]);
    }

    public function show(Article $article)
    {
        abort_unless($article->published_at && $article->published_at->isPast(), 404);

        $article->load(['author', 'destination.category']);
        $others = Article::published()->with('destination')->whereKeyNot($article->id)->latest('published_at')->take(3)->get();

        return view('artikel.show', compact('article', 'others'));
    }
}
