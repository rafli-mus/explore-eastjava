@extends('layouts.site')

@section('title', $article->title)

@section('content')
    <article class="container-site max-w-3xl pt-12">
        <a href="{{ route('artikel.index') }}" class="text-sm text-slate-500 hover:text-brand-700">← Semua artikel</a>
        <h1 class="mt-4 font-display text-4xl leading-tight font-semibold text-slate-900 md:text-5xl">{{ $article->title }}</h1>
        <p class="mt-4 text-sm text-slate-500">Oleh {{ $article->author->name }} · {{ $article->published_at->translatedFormat('j F Y') }} · {{ $article->readingMinutes() }} menit baca</p>
        <x-cover :src="$article->coverUrl()" :alt="$article->title" :seed="$article->destination?->category?->name" class="mt-8 h-80 rounded-3xl" />
        <p class="mt-8 text-xl leading-relaxed text-slate-700">{{ $article->excerpt }}</p>
        <div class="mt-6 space-y-5 text-lg leading-relaxed text-slate-600">
            @foreach (preg_split('/\R{2,}/', $article->body) as $paragraph)
                <p>{!! nl2br(e($paragraph)) !!}</p>
            @endforeach
        </div>

        @if ($article->destination)
            <a href="{{ route('destinasi.show', $article->destination) }}" class="card card-hover mt-10 flex items-center gap-4 rounded-3xl p-4">
                <x-cover :src="$article->destination->photoUrl()" alt="" :seed="$article->destination->category->name" class="size-20 shrink-0 rounded-2xl" />
                <div>
                    <p class="text-xs text-slate-400">Destinasi terkait</p>
                    <p class="font-display text-xl font-semibold text-slate-900">{{ $article->destination->name }}</p>
                    <p class="text-sm text-brand-700">Lihat detail & paket →</p>
                </div>
            </a>
        @endif
    </article>

    @if ($others->isNotEmpty())
        <section class="container-site mt-16">
            <h2 class="font-display text-2xl font-semibold text-slate-900">Artikel lainnya</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($others as $other)
                    @include('partials.article-card', ['article' => $other])
                @endforeach
            </div>
        </section>
    @endif
@endsection
