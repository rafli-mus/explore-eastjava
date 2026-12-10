@extends('layouts.site')

@section('title', 'Galeri Foto')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Galeri',
        'title' => 'Potret <span class="text-brand-600">alam Jawa Timur.</span>',
        'subtitle' => 'Klik foto untuk melihat detail destinasi dan paket yang mampir ke sana.',
    ])

    <section class="container-site">
        <div class="mb-6 flex flex-wrap gap-2">
            <a href="{{ route('galeri') }}" class="rounded-full px-4 py-1.5 text-sm font-semibold {{ ! request('kategori') ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('galeri', ['kategori' => $category->slug]) }}" class="rounded-full px-4 py-1.5 text-sm font-semibold {{ request('kategori') === $category->slug ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <p class="mb-4 text-sm text-slate-500"><strong class="text-slate-800">{{ $photos->count() }}</strong> foto dari Wikimedia Commons. Arahkan kursor untuk melihat nama tempat & fotografernya.</p>
        <div class="columns-1 gap-4 sm:columns-2 lg:columns-3 xl:columns-4">
            @forelse ($photos as $photo)
                @php($d = $photo['destination'])
                <figure class="group relative mb-4 break-inside-avoid overflow-hidden rounded-3xl bg-slate-200">
                    <a href="{{ route('destinasi.show', $d) }}">
                        <x-foto :src="$photo['src']" :alt="$d->name" sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw" class="w-full transition duration-700 group-hover:scale-105" />
                        <span class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-0 transition group-hover:opacity-100"></span>
                        <span class="absolute top-3 left-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[11px] font-semibold text-brand-800">{{ $d->kabupaten }}</span>
                        <figcaption class="absolute inset-x-0 bottom-0 translate-y-2 p-5 text-white opacity-0 transition group-hover:translate-y-0 group-hover:opacity-100">
                            <p class="font-display text-lg font-semibold">{{ $d->name }}</p>
                            <p class="text-xs text-white/75">{{ $d->category->name }} · Kec. {{ $d->kecamatan }}</p>
                            @if ($photo['credit'])
                                <p class="mt-1 text-[10px] text-white/55">Foto: {{ $photo['credit'] }}</p>
                            @endif
                        </figcaption>
                    </a>
                </figure>
            @empty
                <p class="text-slate-500">Belum ada foto.</p>
            @endforelse
        </div>
    </section>
@endsection
