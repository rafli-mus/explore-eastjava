<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Kelola artikel / tips wisata (CRUD + upload sampul, khusus admin).
 */
class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['author', 'destination']);

        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->input('q').'%');
        }

        if ($request->input('status') === 'draf') {
            $query->whereNull('published_at');
        } elseif ($request->input('status') === 'terbit') {
            $query->whereNotNull('published_at');
        }

        return view('admin.articles.index', ['articles' => $query->latest()->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.articles.form', ['article' => new Article(['published_at' => now()]), 'destinations' => Destination::orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);
        $validated['user_id'] = $request->user()->id;
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('artikel', 'public');
        }
        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', ['article' => $article, 'destinations' => Destination::orderBy('name')->get(['id', 'name'])]);
    }

    public function update(Request $request, Article $article)
    {
        $validated = $this->validatedData($request, $article);
        $lama = $article->cover;

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('artikel', 'public');
        } else {
            unset($validated['cover']);
        }

        $article->update($validated);

        if ($request->hasFile('cover') && $lama) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $cover = $article->cover;
        $article->delete();

        if ($cover) {
            Storage::disk('public')->delete($cover);
        }

        return back()->with('success', 'Artikel dihapus.');
    }

    private function validatedData(Request $request, ?Article $article = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160', Rule::unique('articles', 'title')->ignore($article)],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string', 'min:100'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'published_at' => ['nullable', 'date'],
        ], [], ['title' => 'judul', 'destination_id' => 'destinasi', 'excerpt' => 'ringkasan', 'body' => 'isi artikel', 'cover' => 'gambar sampul', 'published_at' => 'tanggal terbit']);

        $validated['slug'] = Str::slug($validated['title']);
        // Draf: kosongkan tanggal terbit.
        $validated['published_at'] = $request->boolean('draft') ? null : ($validated['published_at'] ?? now());

        return $validated;
    }
}
