@extends('layouts.site')

@section('title', $destination->name)
@section('overlay_nav', true)

@section('content')
    {{-- Foto utama --}}
    <section class="relative flex min-h-[70vh] items-end overflow-hidden bg-brand-950 text-white">
        <x-cover :src="$destination->photoUrl()" alt="" :seed="$destination->category->name" class="absolute! inset-0 size-full" />
        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/40 to-brand-950/40"></div>
        <div class="container-site relative pt-32 pb-12">
            <nav class="text-sm text-white/60">
                <a href="{{ route('destinasi.index') }}" class="hover:text-white">Destinasi</a> /
                <a href="{{ route('destinasi.index', ['kategori' => $destination->category->slug]) }}" class="hover:text-white">{{ $destination->category->name }}</a>
            </nav>
            <h1 class="mt-3 max-w-4xl font-display text-5xl leading-tight font-semibold md:text-6xl">{{ $destination->name }}</h1>
            <div class="mt-5 flex flex-wrap gap-2">
                <span class="chip bg-white/15 text-white backdrop-blur">{{ $destination->location() }}</span>
                @if ($destination->is_hidden_gem)
                    <span class="chip bg-sun text-brand-950">Hidden gem</span>
                @endif
                @if ($destination->is_addon)
                    <span class="chip bg-white text-brand-800">Tersedia sebagai add-on</span>
                @endif
            </div>
        </div>
    </section>

    <section class="container-site mt-10 grid gap-10 lg:grid-cols-[1fr_380px]">
        <div>
            <h2 class="font-display text-2xl font-semibold text-slate-900">Tentang destinasi ini</h2>
            <p class="mt-4 text-lg leading-relaxed whitespace-pre-line text-slate-600">{{ $destination->description }}</p>

            {{-- Paket yang mengunjungi destinasi ini --}}
            <div class="mt-12">
                <h2 class="font-display text-2xl font-semibold text-slate-900">Paket yang mampir ke sini</h2>
                @if ($packages->isEmpty())
                    <div class="card mt-4 rounded-3xl p-8 text-slate-500">
                        @if ($destination->is_addon)
                            Destinasi ini bisa dikunjungi lewat <strong>add-on Ekstensi Bromo</strong> saat memesan paket apa pun.
                        @else
                            Belum ada paket yang memuat destinasi ini. Hubungi kami untuk trip custom: {{ config('wisata.phone') }}.
                        @endif
                        <a href="{{ route('paket.index') }}" class="btn btn-primary mt-4 rounded-full">Lihat semua paket</a>
                    </div>
                @else
                    <div class="mt-5 grid gap-6 md:grid-cols-2">
                        @foreach ($packages as $package)
                            @include('partials.package-card', ['package' => $package])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
            <div class="card rounded-3xl p-6">
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Harga tiket (estimasi)</dt><dd class="font-semibold text-slate-900">{{ $destination->ticket_price ? 'Rp '.number_format($destination->ticket_price, 0, ',', '.') : 'Gratis' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Jam buka</dt><dd class="text-right font-semibold text-slate-900">{{ $destination->opening_hours ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Kategori</dt><dd class="font-semibold text-slate-900">{{ $destination->category->name }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Lokasi</dt><dd class="text-right font-semibold text-slate-900">{{ $destination->location() }}</dd></div>
                </dl>
                <a href="{{ $packages->isNotEmpty() ? route('paket.show', $packages->first()) : route('paket.index') }}" class="btn btn-primary mt-6 w-full rounded-full">Pesan trip ke sini</a>
            </div>

            @if ($destination->latitude)
                @php($point = [['name' => $destination->name, 'lat' => $destination->latitude, 'lng' => $destination->longitude, 'category' => $destination->category->name]])
                <div class="card overflow-hidden rounded-3xl">
                    <div data-map='@json($point)' data-zoom="11" class="h-64"></div>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $destination->latitude }},{{ $destination->longitude }}" target="_blank" rel="noopener" class="block px-5 py-3 text-sm font-semibold text-brand-700 hover:bg-brand-50">Buka di Google Maps ↗</a>
                </div>
            @endif

        </aside>
    </section>

    @if ($nearby->isNotEmpty())
        <section class="container-site mt-20">
            <h2 class="font-display text-2xl font-semibold text-slate-900">Destinasi terdekat</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($nearby as $near)
                    <div>
                        @include('partials.destination-card', ['destination' => $near, 'height' => 'h-60'])
                        <p class="mt-2 text-xs text-slate-500">± {{ number_format($near->distance, 1, ',', '.') }} km dari {{ $destination->name }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
