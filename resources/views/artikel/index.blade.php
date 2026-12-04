@extends('layouts.site')

@section('title', 'Artikel & Tips Wisata')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Artikel',
        'title' => 'Tips, itinerary, & <span class="text-brand-600">cerita perjalanan.</span>',
    ])

    <section class="container-site">
        <form method="GET" class="card mb-8 flex max-w-xl gap-2 rounded-full p-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari artikel…" class="flex-1 bg-transparent px-4 text-sm focus:outline-none">
            <button class="btn btn-primary rounded-full">Cari</button>
        </form>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $article)
                @include('partials.article-card', ['article' => $article])
            @empty
                <div class="card col-span-full rounded-3xl p-12 text-center text-slate-500">Artikel tidak ditemukan.</div>
            @endforelse
        </div>
        <div class="mt-10">{{ $articles->links() }}</div>
    </section>
@endsection
