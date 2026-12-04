{{-- Kartu artikel. @include('partials.article-card', ['article' => $article]) --}}
<a href="{{ route('artikel.show', $article) }}" class="group card card-hover flex h-full flex-col overflow-hidden rounded-3xl">
    <x-cover :src="$article->coverUrl()" :alt="$article->title" :seed="$article->destination?->category?->name" class="h-48" />
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs text-slate-400">{{ $article->published_at?->translatedFormat('j F Y') }} · {{ $article->readingMinutes() }} menit baca</p>
        <h3 class="mt-2 line-clamp-2 min-h-[3.5rem] font-display text-xl leading-snug font-semibold text-slate-900 group-hover:text-brand-700">{{ $article->title }}</h3>
        <p class="mt-2 line-clamp-3 min-h-[3.75rem] text-sm text-slate-500">{{ $article->excerpt }}</p>
        <span class="mt-auto pt-4 text-sm font-semibold text-brand-700">Baca selengkapnya →</span>
    </div>
</a>
