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
                <span class="chip bg-white text-brand-800">{{ $destination->kecamatan }}, {{ $destination->kabupaten }}</span>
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
                        Belum ada paket yang memuat destinasi ini. Hubungi kami untuk trip custom: {{ config('wisata.phone') }}.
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
                {{-- Google Maps asli (embed, tanpa API key): citra satelit di titik destinasi --}}
                @php($ll = $destination->latitude.','.$destination->longitude)
                <div class="card overflow-hidden rounded-3xl">
                    <iframe src="https://maps.google.com/maps?q={{ $ll }}&t=k&z=13&hl=id&output=embed" class="block h-72 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi {{ $destination->name }} di Google Maps" allowfullscreen></iframe>
                    <div class="grid grid-cols-2 divide-x divide-slate-100 border-t border-slate-100 text-sm font-semibold">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $ll }}" target="_blank" rel="noopener" class="px-4 py-3 text-center text-brand-700 hover:bg-brand-50">Buka Google Maps ↗</a>
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $ll }}" target="_blank" rel="noopener" class="px-4 py-3 text-center text-brand-700 hover:bg-brand-50">Petunjuk arah ↗</a>
                    </div>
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
