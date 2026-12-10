@extends('layouts.site')

@section('title', 'Destinasi Wisata Alam Jawa Timur')

@section('content')
    @php
        $icons = ['air-terjun' => 'air-terjun', 'danau-telaga' => 'danau', 'goa' => 'goa', 'gunung-kawah' => 'gunung', 'pantai' => 'pantai', 'pulau-snorkeling' => 'snorkeling', 'savana-taman-nasional' => 'savana'];
        $filtered = request()->hasAny(['q', 'kategori', 'kabupaten', 'jenis', 'tiket']);
    @endphp

    {{-- ================= Pembuka berfoto ================= --}}
    <section class="container-site pt-8">
        <div class="relative flex min-h-[380px] flex-col justify-end overflow-hidden rounded-[2rem] bg-brand-950 p-6 pb-14 text-white md:min-h-[440px] md:p-10 md:pb-16">
            <x-foto :src="$heroPhoto['src']" :alt="$heroPhoto['place']" :eager="true" class="absolute inset-0 size-full object-cover" />
            <span class="absolute inset-0 bg-gradient-to-t from-brand-950/95 via-brand-950/45 to-brand-950/10"></span>
            <span class="absolute top-5 left-5 inline-flex items-center gap-1 rounded-full bg-black/40 px-3 py-1 text-xs text-white/80 backdrop-blur">@include('partials.icon', ['name' => 'pin', 'class' => 'size-3'])&nbsp;{{ $heroPhoto['place'] }}</span>
            <div class="relative max-w-3xl">
                <p class="section-eyebrow text-sun!">Katalog destinasi</p>
                <h1 class="mt-2 font-display text-4xl leading-tight font-bold tracking-tight md:text-6xl">Wisata alam Jawa Timur, dari gunung sampai pulau.</h1>
                <div class="mt-6 flex flex-wrap gap-x-8 gap-y-3 text-sm text-white/75">
                    <p><strong class="font-display text-3xl text-white">{{ $categories->sum('destinations_count') }}</strong> destinasi</p>
                    <p><strong class="font-display text-3xl text-white">{{ $kabupatens->count() }}</strong> kabupaten/kota</p>
                    <p><strong class="font-display text-3xl text-white">{{ $categories->where('destinations_count', '>', 0)->count() }}</strong> jenis alam</p>
                </div>
            </div>
            @if ($heroPhoto['credit'])
                <p class="absolute top-6 right-5 hidden text-xs text-white/55 sm:block">{{ $heroPhoto['credit'] }}</p>
            @endif
        </div>

        {{-- Pencarian (mengapung di bawah foto) --}}
        <form method="GET" class="relative z-10 mx-auto -mt-8 grid max-w-5xl gap-2 rounded-3xl bg-white p-3 shadow-xl ring-1 ring-slate-100 md:grid-cols-[2fr_1fr_1fr_1fr_auto]">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama tempat, kecamatan, kata kunci…" class="input border-0 bg-slate-50">
            <select name="kabupaten" class="input border-0 bg-slate-50">
                <option value="">Semua kabupaten</option>
                @foreach ($kabupatens as $kabupaten)
                    <option value="{{ $kabupaten }}" @selected(request('kabupaten') === $kabupaten)>{{ $kabupaten }}</option>
                @endforeach
            </select>
            <select name="jenis" class="input border-0 bg-slate-50">
                <option value="">Semua jenis</option>
                <option value="populer" @selected(request('jenis') === 'populer')>Populer</option>
                <option value="tersembunyi" @selected(request('jenis') === 'tersembunyi')>Hidden gem</option>
            </select>
            <select name="tiket" class="input border-0 bg-slate-50">
                <option value="">Semua harga tiket</option>
                <option value="gratis" @selected(request('tiket') === 'gratis')>Gratis</option>
                <option value="murah" @selected(request('tiket') === 'murah')>≤ Rp10.000</option>
            </select>
            <button class="btn btn-primary rounded-2xl px-6">Cari</button>
        </form>
    </section>

    {{-- ================= Chip kategori ================= --}}
    <section class="container-site mt-10">
        <div class="flex flex-wrap justify-center gap-2">
            <a href="{{ route('destinasi.index', request()->except('kategori')) }}" @class([
                'inline-flex shrink-0 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold transition',
                'bg-brand-700 text-white shadow-lg shadow-brand-700/25' => ! request('kategori'),
                'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-brand-300' => request('kategori'),
            ])>
                @include('partials.icon', ['name' => 'kompas', 'class' => 'size-4'])
                Semua
            </a>
            @foreach ($categories as $category)
                @continue($category->destinations_count === 0)
                @php($active = request('kategori') === $category->slug)
                <a href="{{ route('destinasi.index', [...request()->except('kategori'), 'kategori' => $category->slug]) }}" @class([
                    'inline-flex shrink-0 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold transition',
                    'bg-brand-700 text-white shadow-lg shadow-brand-700/25' => $active,
                    'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-brand-300' => ! $active,
                ])>
                    @include('partials.icon', ['name' => $icons[$category->slug] ?? 'kompas', 'class' => 'size-4'])
                    {{ $category->name }}
                    <span @class(['rounded-full px-1.5 text-[11px]', 'bg-white/20' => $active, 'bg-slate-100 text-slate-500' => ! $active])>{{ $category->destinations_count }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= Peta Google Maps: daftar kiri, peta kanan ================= --}}
    @if ($mapPoints->isNotEmpty())
        @php($start = $mapPoints->first())
        <section class="container-site mt-6" id="peta">
            <div class="grid overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-100 lg:grid-cols-[340px_1fr]" data-gmap>
                <div class="flex flex-col border-slate-100 lg:border-r">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <p class="font-display text-lg font-bold text-slate-900">Peta destinasi</p>
                        <p class="text-xs text-slate-500">Pilih tempat, peta langsung pindah ke lokasinya.</p>
                    </div>
                    <ul class="max-h-64 overflow-y-auto p-2 lg:h-[380px] lg:max-h-none">
                        @foreach ($mapPoints as $point)
                            <li>
                                <button type="button" data-gmap-item data-lat="{{ $point['lat'] }}" data-lng="{{ $point['lng'] }}" data-name="{{ $point['name'] }}" data-url="{{ $point['url'] }}" data-meta="{{ $point['kabupaten'] }} · Tiket {{ $point['ticket'] }}"
                                        @class(['flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left transition hover:bg-slate-50', 'bg-white shadow-sm ring-1 ring-brand-200' => $loop->first])>
                                    @if ($point['photo'])
                                        <img src="{{ $point['photo'] }}" alt="" loading="lazy" class="size-10 shrink-0 rounded-lg object-cover">
                                    @else
                                        <span class="size-10 shrink-0 rounded-lg" style="background: {{ $point['color'] }}"></span>
                                    @endif
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-slate-800">{{ $point['name'] }}</span>
                                        <span class="flex items-center gap-1.5 text-xs text-slate-400"><span class="size-2 rounded-full" style="background: {{ $point['color'] }}"></span>{{ $point['kabupaten'] }} · {{ $point['category'] }}</span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="relative min-h-80 bg-slate-200 lg:min-h-0">
                    <iframe data-gmap-frame src="https://maps.google.com/maps?q={{ $start['lat'] }},{{ $start['lng'] }}&t=k&z=13&hl=id&output=embed" class="absolute inset-0 size-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Google Maps" allowfullscreen></iframe>
                    <div class="absolute top-3 right-3 flex rounded-full bg-white p-1 text-xs font-semibold shadow-lg">
                        <button type="button" data-gmap-type="k" class="min-h-10 rounded-full bg-brand-700 px-3 py-1 text-white">Satelit</button>
                        <button type="button" data-gmap-type="m" class="min-h-10 rounded-full px-3 py-1 text-slate-600">Peta</button>
                    </div>
                    {{-- Kartu info tempat yang sedang dipilih --}}
                    <div class="absolute right-3 bottom-3 left-3 flex items-center justify-between gap-3 rounded-2xl bg-white/95 px-4 py-3 shadow-xl backdrop-blur sm:left-auto sm:w-96">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900" data-gmap-name>{{ $start['name'] }}</p>
                            <p class="text-xs text-slate-500" data-gmap-meta>{{ $start['kabupaten'] }} · Tiket {{ $start['ticket'] }}</p>
                        </div>
                        <div class="flex shrink-0 gap-1.5">
                            <a data-gmap-detail href="{{ $start['url'] }}" class="btn btn-secondary rounded-full px-3 py-1.5 text-xs">Detail</a>
                            <a data-gmap-route href="https://www.google.com/maps/dir/?api=1&destination={{ $start['lat'] }},{{ $start['lng'] }}" target="_blank" rel="noopener" class="btn btn-primary rounded-full px-3 py-1.5 text-xs">Rute ↗</a>
                        </div>
                    </div>
                </div>
            </div>
            <p class="mt-2 text-xs text-slate-400">Peta © Google. Titik lokasi perkiraan.</p>
        </section>
    @endif

    {{-- ================= Grid kartu destinasi ================= --}}
    <section class="container-site mt-12">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="section-eyebrow">{{ $categories->firstWhere('slug', request('kategori'))?->name ?? 'Semua destinasi' }}</p>
                <h2 class="font-display text-3xl font-bold tracking-tight text-slate-900">{{ $destinations->count() }} tempat {{ $filtered ? 'cocok dengan pencarianmu' : 'siap dijelajahi' }}</h2>
            </div>
            @if ($filtered)
                <a href="{{ route('destinasi.index') }}" class="btn btn-secondary rounded-full">Hapus filter</a>
            @endif
        </div>

        @if ($destinations->isEmpty())
            <div class="card mt-6 rounded-3xl p-12 text-center text-slate-500">Tidak ada destinasi yang cocok. Coba ubah filter.</div>
        @else
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($destinations as $destination)
                    @include('partials.destination-card', ['destination' => $destination, 'height' => 'h-80'])
                @endforeach
            </div>
        @endif
    </section>
@endsection
