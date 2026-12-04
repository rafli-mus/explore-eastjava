@extends('layouts.site')

@section('title', 'Galeri Foto')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Galeri',
        'title' => 'Potret <span class="text-brand-600">Banyuwangi & sekitarnya.</span>',
        'subtitle' => 'Klik foto untuk melihat detail destinasi dan paket yang mampir ke sana.',
    ])

    <section class="container-site">
        <div class="mb-6 flex flex-wrap gap-2">
            <a href="{{ route('galeri') }}" class="rounded-full px-4 py-1.5 text-sm font-semibold {{ ! request('kategori') ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('galeri', ['kategori' => $category->slug]) }}" class="rounded-full px-4 py-1.5 text-sm font-semibold {{ request('kategori') === $category->slug ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <div class="columns-1 gap-4 sm:columns-2 lg:columns-3">
            @forelse ($photos as $photo)
                <figure class="group relative mb-4 break-inside-avoid overflow-hidden rounded-3xl">
                    <a href="{{ route('destinasi.show', $photo) }}">
                        <img src="{{ $photo->photoUrl() }}" alt="{{ $photo->name }}" loading="lazy" class="w-full transition duration-700 group-hover:scale-105">
                        <span class="photo-shade absolute inset-0 opacity-0 transition group-hover:opacity-100"></span>
                        <figcaption class="absolute inset-x-0 bottom-0 translate-y-2 p-5 text-white opacity-0 transition group-hover:translate-y-0 group-hover:opacity-100">
                            <p class="font-display text-lg font-semibold">{{ $photo->name }}</p>
                            <p class="text-xs text-white/75">{{ $photo->category->name }} · Kec. {{ $photo->kecamatan }}</p>
                        </figcaption>
                    </a>
                </figure>
            @empty
                <p class="text-slate-500">Belum ada foto.</p>
            @endforelse
        </div>
    </section>
@endsection
