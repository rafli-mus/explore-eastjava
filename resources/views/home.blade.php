@extends('layouts.site')

@section('title', 'Paket Wisata Alam Jawa Timur')
@section('overlay_nav', true)

@section('content')
    {{-- ================= Hero foto layar penuh ================= --}}
    <section class="relative flex min-h-[92vh] items-end overflow-hidden bg-brand-950 text-white">
        {{-- Slideshow foto (berganti tiap 6 detik, diatur app.js) --}}
        <div data-slideshow class="absolute inset-0">
            @forelse ($slides as $slide)
                <x-foto :src="$slide->photoUrl()" :alt="$slide->name" :eager="$loop->first" data-slide="{{ $slide->name }}"
                     @class(['absolute inset-0 size-full object-cover transition-opacity duration-[1500ms]', 'animate-ken-burns opacity-100' => $loop->first, 'opacity-0' => ! $loop->first]) />
            @empty
                @if ($hero?->photo)
                    <x-foto :src="$hero->photoUrl()" :alt="$hero->name" :eager="true" class="absolute inset-0 size-full animate-ken-burns object-cover" />
                @endif
            @endforelse
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/40 to-brand-950/30"></div>

        <div class="container-site relative pt-32 pb-14">
            <p class="section-eyebrow animate-fade-up text-sun!">
                <span class="size-2 animate-pulse-dot rounded-full bg-sun"></span>
                Wisata Alam Jawa Timur
            </p>
            <h1 class="mt-4 max-w-4xl animate-fade-up font-display text-5xl leading-[1.1] font-bold tracking-tight [animation-delay:100ms] md:text-7xl">
                Jelajahi Jawa Timur,
                {{-- block + padding bawah supaya ekor huruf (g, p) tidak terpotong oleh background-clip --}}
                <span class="text-gradient block pb-2">dari Bromo sampai Gili Labak.</span>
            </h1>
            <p class="mt-6 max-w-2xl animate-fade-up text-lg text-white/80 [animation-delay:200ms]">
                {{ $stats['destinations'] }} destinasi wisata alam di {{ $stats['kabupaten'] }} kabupaten/kota: sunrise Bromo, kawah Ijen, Tumpak Sewu, Ranu Kumbolo, sampai pantai Malang, Pacitan, dan Madura.
                Transport, tiket, dan pemandu sudah diatur, tinggal pilih paketnya.
            </p>

            {{-- Pencarian cepat --}}
            <form action="{{ route('paket.index') }}" method="GET" class="mt-10 grid max-w-4xl animate-fade-up gap-2 rounded-3xl bg-white p-2 text-slate-800 shadow-2xl shadow-black/30 [animation-delay:300ms] md:grid-cols-[1.4fr_1fr_1fr_auto]">
                <label class="rounded-2xl px-4 py-2.5 hover:bg-slate-50">
                    <span class="block text-[11px] font-bold tracking-wider text-slate-400 uppercase">Mau ke mana?</span>
                    <input type="text" name="q" placeholder="Bromo, Ijen, Tumpak Sewu…" class="w-full bg-transparent text-sm font-semibold placeholder:font-normal placeholder:text-slate-400 focus:outline-none">
                </label>
                <label class="rounded-2xl px-4 py-2.5 hover:bg-slate-50">
                    <span class="block text-[11px] font-bold tracking-wider text-slate-400 uppercase">Durasi</span>
                    <select name="durasi" class="min-h-10 w-full bg-transparent text-sm font-semibold focus:outline-none">
                        <option value="">Semua durasi</option>
                        <option value="1">1 hari</option>
                        <option value="2">2 hari 1 malam</option>
                        <option value="3">3 hari 2 malam</option>
                        <option value="4">4 hari atau lebih</option>
                    </select>
                </label>
                <label class="rounded-2xl px-4 py-2.5 hover:bg-slate-50">
                    <span class="block text-[11px] font-bold tracking-wider text-slate-400 uppercase">Budget / orang</span>
                    <select name="budget" class="min-h-10 w-full bg-transparent text-sm font-semibold focus:outline-none">
                        <option value="">Bebas</option>
                        <option value="500000">≤ Rp500 rb</option>
                        <option value="1500000">≤ Rp1,5 jt</option>
                        <option value="3000000">≤ Rp3 jt</option>
                    </select>
                </label>
                <button class="btn btn-primary rounded-2xl px-7 py-4 text-base">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14Zm10 3-4.35-4.35"/></svg>
                    Cari Paket
                </button>
            </form>

            @if ($slides->count() > 1)
                <div class="mt-8 flex items-center gap-3 text-sm text-white/70">
                    <span class="flex gap-1.5">
                        @foreach ($slides as $slide)
                            <button type="button" data-slide-dot="{{ $loop->index }}" aria-label="{{ $slide->name }}" @class(['h-10 rounded-full bg-clip-content py-[17px] transition-all', 'w-8 bg-sun' => $loop->first, 'w-3 bg-white/40' => ! $loop->first])></button>
                        @endforeach
                    </span>
                    <span data-slide-name>{{ $slides->first()->name }}</span>
                </div>
            @endif

            <div class="mt-10 grid max-w-3xl grid-cols-2 gap-6 border-t border-white/15 pt-8 md:grid-cols-4">
                @foreach ([
                    ['value' => $stats['destinations'], 'label' => 'Destinasi'],
                    ['value' => $stats['packages'], 'label' => 'Paket wisata'],
                    ['value' => $stats['kabupaten'], 'label' => 'Kabupaten/kota'],
                    ['value' => $stats['accommodations'], 'label' => 'Pilihan penginapan'],
                ] as $stat)
                    <div>
                        <p class="font-display text-4xl font-semibold"><span data-count="{{ $stat['value'] }}" data-decimals="{{ $stat['decimals'] ?? 0 }}">0</span></p>
                        <p class="mt-1 text-sm text-white/60">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Katalog: angka + grid bento foto ================= --}}
    <section class="relative overflow-hidden bg-[#0d1513] py-20 text-white lg:py-28">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_15%_40%,rgba(20,184,166,0.15),transparent_45%)]"></div>
        <div class="container-site relative grid items-center gap-12 lg:grid-cols-[0.85fr_1.5fr]">
            <div class="reveal">
                <p class="section-eyebrow text-sun!">Katalog wisata alam</p>
                <p class="mt-1 font-display text-[7rem] leading-[0.9] font-bold tracking-tighter md:text-[9rem]">
                    <span data-count="{{ $stats['destinations'] }}">0</span><span class="text-brand-400">.</span>
                </p>
                <p class="mt-4 text-xl font-semibold">destinasi di {{ $stats['kabupaten'] }} kabupaten/kota Jawa Timur</p>
                <p class="mt-3 max-w-md text-white/60">Dari kaldera Bromo dan kawah Ijen, air terjun Lumajang & Malang, sampai pantai Pacitan dan pulau kecil Madura. Semua foto asli lokasinya.</p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach ($categories as $category)
                        @continue($category->destinations_count === 0)
                        <a href="{{ route('destinasi.index', ['kategori' => $category->slug]) }}" class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-semibold text-white/80 transition hover:border-sun hover:text-sun">
                            {{ $category->name }} <span class="text-white/40">{{ $category->destinations_count }}</span>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('destinasi.index') }}" class="btn btn-sun mt-8 rounded-full">Jelajahi katalog →</a>
            </div>

            @if ($wall->isNotEmpty())
                <div class="grid auto-rows-[10rem] grid-cols-2 gap-3 sm:auto-rows-[12rem] md:grid-cols-4 md:gap-4">
                    @foreach ($wall as $photo)
                        <a href="{{ $photo['url'] }}" style="--delay: {{ $loop->index * 80 }}ms"
                           @class(['reveal group relative overflow-hidden rounded-3xl bg-white/5 ring-1 ring-white/10', 'col-span-2 row-span-2' => $loop->first])>
                            <x-foto :src="$photo['src']" :alt="$photo['name']" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-110" />
                            <span class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/0 to-transparent"></span>
                            <span class="absolute inset-x-4 bottom-3">
                                <span class="block text-[11px] font-semibold tracking-widest text-white/60 uppercase">{{ $photo['place'] }}</span>
                                <span @class(['block font-display leading-tight font-bold', 'text-2xl' => $loop->first, 'text-sm' => ! $loop->first])>{{ $photo['name'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ================= Kategori (kartu foto) ================= --}}
    <section class="container-site mt-16">
        <div class="reveal flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-eyebrow">Pilih gaya liburan</p>
                <h2 class="section-title">Mau liburan seperti apa?</h2>
            </div>
            <a href="{{ route('destinasi.index') }}" class="btn btn-secondary rounded-full">Lihat semua destinasi →</a>
        </div>
        @php($icons = ['air-terjun' => 'air-terjun', 'danau-telaga' => 'danau', 'goa' => 'goa', 'gunung-kawah' => 'gunung', 'pantai' => 'pantai', 'pulau-snorkeling' => 'snorkeling', 'savana-taman-nasional' => 'savana'])
        <div class="mt-8 flex snap-x gap-4 overflow-x-auto pb-4 [scrollbar-width:thin]">
            @foreach ($categories as $category)
                @continue($category->destinations_count === 0)
                <a href="{{ route('destinasi.index', ['kategori' => $category->slug]) }}" class="group relative h-80 w-60 shrink-0 snap-start overflow-hidden rounded-3xl bg-brand-800">
                    @if ($categoryPhotos->get($category->id))
                        <x-foto :src="$categoryPhotos->get($category->id)" :alt="$category->name" sizes="(min-width: 1024px) 25vw, 50vw" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-110" />
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-brand-500 via-brand-700 to-brand-950"></div>
                        <span class="absolute inset-x-0 top-1/4 flex justify-center text-white/80 transition duration-500 group-hover:scale-110">@include('partials.icon', ['name' => $icons[$category->slug] ?? 'kompas', 'class' => 'size-20', 'stroke' => 1.2])</span>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
                    <span class="absolute top-4 left-4 rounded-full bg-black/40 px-3 py-1 text-xs font-bold text-white backdrop-blur">{{ $category->destinations_count }} tempat</span>
                    <div class="absolute inset-x-5 bottom-5 text-white">
                        <p class="font-display text-2xl leading-tight font-bold">{{ $category->name }}</p>
                        <p class="mt-2 inline-flex items-center gap-1 text-sm text-white/70 transition group-hover:gap-2 group-hover:text-sun">Jelajahi <span>→</span></p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= Paket unggulan ================= --}}
    <section class="container-site mt-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="reveal">
                <p class="section-eyebrow">Paket Wisata</p>
                <h2 class="section-title">Tinggal pilih, kami yang urus.</h2>
                <p class="mt-3 max-w-xl text-slate-500">Setiap paket sudah jelas: destinasi per hari, penginapan beserta harganya, dan apa saja yang termasuk.</p>
            </div>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary rounded-full">Lihat semua paket →</a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredPackages as $package)
                <div class="reveal h-full" style="--delay: {{ $loop->index * 80 }}ms">@include('partials.package-card', ['package' => $package])</div>
            @endforeach
        </div>
    </section>

    {{-- ================= Sorotan Bromo ================= --}}
    @if ($bromo)
        <section class="container-site mt-24">
            <div class="reveal grid overflow-hidden rounded-[2rem] bg-brand-950 text-white shadow-2xl lg:grid-cols-[1.2fr_1fr]">
                <div class="relative min-h-80">
                    <x-cover :src="$bromo->photoUrl()" :alt="$bromo->name" seed="Gunung & Kawah" class="absolute! inset-0 size-full" />
                    <span class="absolute bottom-4 left-4 rounded-full bg-black/50 px-3 py-1 text-xs text-white/80 backdrop-blur">{{ $bromo->name }}</span>
                </div>
                <div class="relative p-8 md:p-12">
                    <div class="bg-dots absolute inset-0 opacity-10"></div>
                    <div class="relative">
                        <p class="section-eyebrow text-sun!">Destinasi utama · TN Bromo Tengger Semeru</p>
                        <h2 class="mt-2 font-display text-4xl font-semibold md:text-5xl">Sunrise di Bromo</h2>
                        <p class="mt-4 text-white/75">Jip 4x4 berangkat dini hari ke Penanjakan, lalu turun ke lautan pasir, naik ke bibir kawah, dan berkeliling savana Bukit Teletubbies. Bisa dari Malang, Surabaya, atau digabung dengan Ijen.</p>
                        <ul class="mt-6 grid gap-2 text-sm sm:grid-cols-2">
                            @foreach (['Penanjakan 1', 'Kawah Bromo', 'Pasir Berbisik', 'Bukit Teletubbies'] as $spot)
                                <li class="flex items-center gap-2 rounded-xl bg-white/[0.07] px-3 py-2 ring-1 ring-white/10"><span class="text-sun">●</span>{{ $spot }}</li>
                            @endforeach
                        </ul>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('paket.index', ['q' => 'Bromo']) }}" class="btn btn-sun btn-lg rounded-full">Lihat paket Bromo</a>
                            <a href="{{ route('destinasi.show', $bromo) }}" class="btn btn-ghost-light btn-lg rounded-full">Info destinasi</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= Destinasi populer ================= --}}
    <section class="container-site mt-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="reveal">
                <p class="section-eyebrow">Destinasi Populer</p>
                <h2 class="section-title">Ikon wisata alam Jawa Timur</h2>
            </div>
            <a href="{{ route('destinasi.index') }}" class="btn btn-secondary rounded-full">Semua destinasi & peta →</a>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($popular as $destination)
                <div @class(['reveal h-full', 'sm:col-span-2 sm:row-span-2' => $loop->first]) style="--delay: {{ $loop->index * 60 }}ms">
                    @include('partials.destination-card', ['destination' => $destination, 'height' => $loop->first ? 'h-72 sm:h-full sm:min-h-[36rem]' : 'h-72'])
                </div>
            @endforeach
            {{-- Kartu ajakan menutup grid supaya tidak ada slot kosong --}}
            <a href="{{ route('destinasi.index') }}" class="reveal group relative flex h-72 flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-sun to-amber-500 p-6 text-brand-950 shadow-lg transition hover:-translate-y-1 hover:shadow-2xl">
                <svg class="pointer-events-none absolute -right-8 -bottom-8 size-48 opacity-15 transition duration-500 group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/></svg>
                <span class="grid size-12 place-items-center rounded-2xl bg-white/40">@include('partials.icon', ['name' => 'kompas', 'class' => 'size-6'])</span>
                <div>
                    <p class="font-display text-4xl font-bold">{{ $stats['destinations'] }}+</p>
                    <p class="mt-1 font-semibold">destinasi menunggu dijelajahi</p>
                    <p class="mt-3 inline-flex items-center gap-1 text-sm font-semibold transition group-hover:gap-2">Lihat semua & peta <span>→</span></p>
                </div>
            </a>
        </div>
    </section>

    {{-- ================= Peta: Google Maps asli (embed) + daftar destinasi, cuaca langsung ================= --}}
    <section class="mt-24 bg-white py-20" data-gmap>
        <div class="container-site">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="section-eyebrow">Peta petualangan</p>
                    <h2 class="section-title">Lihat lokasinya langsung di Google Maps</h2>
                    <p class="mt-3 max-w-2xl text-slate-500">Pilih destinasi di daftar, peta satelit Google langsung terbang ke sana. Bisa digeser, di-zoom, dan dibuka untuk petunjuk arah.</p>
                </div>
                <a href="{{ route('destinasi.index') }}" class="btn btn-secondary rounded-full">Semua titik dalam satu peta →</a>
            </div>

            <div class="mt-8 grid overflow-hidden rounded-3xl border border-slate-200 shadow-xl shadow-brand-950/10 lg:grid-cols-[360px_1fr]">
                {{-- Daftar destinasi + filter kategori --}}
                <div class="flex flex-col border-b border-slate-200 bg-slate-50 lg:border-r lg:border-b-0">
                    <div class="flex flex-wrap gap-1.5 border-b border-slate-200 p-3">
                        <button type="button" data-gmap-filter="" class="min-h-10 rounded-full bg-brand-700 px-3 py-1.5 text-xs font-semibold text-white">Semua</button>
                        @foreach ($categoryColors as $name => $color)
                            @continue(! $mapPoints->contains('category', $name))
                            <button type="button" data-gmap-filter="{{ $name }}" class="inline-flex min-h-10 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-slate-300">
                                <span class="size-2 rounded-full" style="background: {{ $color }}"></span>{{ $name }}
                            </button>
                        @endforeach
                    </div>
                    <ul class="max-h-72 flex-1 overflow-y-auto p-2 lg:max-h-[520px]">
                        @foreach ($mapPoints->sortBy('name') as $point)
                            <li data-gmap-row="{{ $point['category'] }}">
                                <button type="button" data-gmap-item data-lat="{{ $point['lat'] }}" data-lng="{{ $point['lng'] }}" data-name="{{ $point['name'] }}" data-url="{{ $point['url'] }}" data-meta="{{ $point['kabupaten'] }} · Tiket {{ $point['ticket'] }}"
                                        @class(['flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition hover:bg-white', 'bg-white shadow-sm ring-1 ring-brand-200' => $point['name'] === 'Gunung Bromo & Lautan Pasir'])>
                                    <span class="size-2.5 shrink-0 rounded-full" style="background: {{ $point['color'] }}"></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-slate-800">{{ $point['name'] }}</span>
                                        <span class="block text-xs text-slate-400">{{ $point['kabupaten'] }} · {{ $point['category'] }}</span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Google Maps embed (tanpa API key). Mulai dari Bromo. --}}
                @php($start = $mapPoints->firstWhere('name', 'Gunung Bromo & Lautan Pasir') ?? $mapPoints->first())
                <div class="relative min-h-[420px] bg-slate-200 lg:min-h-[600px]">
                    <iframe data-gmap-frame src="https://maps.google.com/maps?q={{ $start['lat'] }},{{ $start['lng'] }}&t=k&z=13&hl=id&output=embed" class="absolute inset-0 size-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Google Maps" allowfullscreen></iframe>
                    <div class="absolute top-3 right-3 flex rounded-full bg-white p-1 text-xs font-semibold shadow-lg">
                        <button type="button" data-gmap-type="k" class="min-h-10 rounded-full bg-brand-700 px-3 py-1.5 text-white">Satelit</button>
                        <button type="button" data-gmap-type="m" class="min-h-10 rounded-full px-3 py-1.5 text-slate-600">Peta</button>
                    </div>
                    <div class="absolute right-3 bottom-6 left-3 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white/95 p-4 shadow-xl backdrop-blur sm:right-auto sm:max-w-md">
                        <div class="min-w-0">
                            <p class="truncate font-display text-lg font-bold text-slate-900" data-gmap-name>{{ $start['name'] }}</p>
                            <p class="text-xs text-slate-500" data-gmap-meta>{{ $start['kabupaten'] }} · Tiket {{ $start['ticket'] }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a data-gmap-detail href="{{ $start['url'] }}" class="btn btn-secondary rounded-full px-3 py-1.5 text-xs">Detail</a>
                            <a data-gmap-route href="https://www.google.com/maps/dir/?api=1&destination={{ $start['lat'] }},{{ $start['lng'] }}" target="_blank" rel="noopener" class="btn btn-primary rounded-full px-3 py-1.5 text-xs">Petunjuk arah ↗</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cuaca langsung dari Open-Meteo (data asli, diperbarui setiap buka halaman) --}}
            <div class="mt-6 rounded-3xl bg-gradient-to-br from-brand-700 to-brand-950 p-6 text-white shadow-xl" data-weather="{{ json_encode($weatherSpots) }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-sun uppercase">
                        <span class="size-2 animate-pulse-dot rounded-full bg-emerald-400"></span>Cuaca saat ini
                    </p>
                    <p class="text-xs text-white/50">Sumber: Open-Meteo.com · real-time</p>
                </div>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($weatherSpots as $i => [$name])
                        <li class="flex items-center gap-3 rounded-2xl bg-white/10 p-3 backdrop-blur" data-weather-row="{{ $i }}">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/15 text-2xl" data-w="icon">⏳</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold">{{ $name }}</p>
                                <p class="text-xs text-white/60" data-w="label">Memuat…</p>
                            </div>
                            <p class="font-display text-2xl font-bold" data-w="temp">–</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= Hidden gems ================= --}}
    @if ($hiddenGems->isNotEmpty())
        <section class="container-site mt-24">
            <div class="grid gap-10 lg:grid-cols-[1fr_2fr]">
                <div class="reveal lg:sticky lg:top-28 lg:self-start">
                    <p class="section-eyebrow">Hidden Gems</p>
                    <h2 class="section-title">Wisata kecil yang jarang orang tahu</h2>
                    <p class="mt-4 text-slate-500">Bukan cuma Bromo dan Ijen. Jawa Timur punya air terjun, pantai sepi, dan pulau kecil yang belum ramai. Kami masukkan ke katalog lengkap dengan lokasi dan harga tiketnya.</p>
                    <a href="{{ route('destinasi.index', ['jenis' => 'tersembunyi']) }}" class="btn btn-primary mt-6 rounded-full">Lihat semua hidden gems</a>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($hiddenGems as $destination)
                        <div class="reveal h-full" style="--delay: {{ $loop->index * 60 }}ms">@include('partials.destination-card', ['destination' => $destination, 'height' => 'h-64'])</div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= Layanan (kartu foto) ================= --}}
    <section class="container-site mt-24">
        <div class="reveal flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-eyebrow">Layanan kami</p>
                <h2 class="section-title">Berangkat dengan cara yang kamu suka</h2>
            </div>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary rounded-full">Bandingkan semua paket →</a>
        </div>
        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-4 lg:grid-rows-[300px_300px]">
            @foreach ([
                ['open-trip', 'Open Trip', 'Gabung rombongan, harga flat per orang. Cocok untuk solo traveler & berdua, jadwal tetap.', route('paket.index', ['tipe' => 'open']), $startPrices['open'], 'lg:col-span-2 lg:row-span-2', 'Menunggu sunrise, kawasan Bromo'],
                ['private-trip', 'Private Trip', 'Rombongan sendiri, jadwal bebas. Makin ramai makin murah.', route('paket.index', ['tipe' => 'private']), $startPrices['private'], 'lg:col-span-2', 'Puncak B29, kawasan Bromo'],
                ['trip-custom', 'Trip Custom', 'Rombongan kantor, kampus, atau keluarga besar. Rute, tanggal, dan penginapan disusun sesuai keinginan.', route('kontak', ['keperluan' => 'custom']), null, 'lg:col-span-2', 'Menuju kawah Bromo'],
            ] as $i => [$key, $title, $text, $url, $price, $span, $place])
                <a href="{{ $url }}" class="reveal group relative flex min-h-72 flex-col justify-end overflow-hidden rounded-3xl bg-brand-900 p-6 text-white lg:min-h-0 shadow-lg transition hover:-translate-y-1 hover:shadow-2xl {{ $span }}" style="--delay: {{ $i * 80 }}ms">
                    <x-foto :src="$scenes[$key]['url']" :alt="$place" sizes="(min-width: 1024px) 33vw, 100vw" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-110" />
                    <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-black/5"></span>
                    <span class="absolute top-5 left-5 rounded-full bg-black/40 px-3 py-1 text-xs text-white/80 backdrop-blur inline-flex items-center gap-1">@include('partials.icon', ['name' => 'pin', 'class' => 'size-3'])&nbsp;{{ $place }}</span>
                    <span class="absolute top-5 right-5 grid size-10 place-items-center rounded-full bg-white/20 backdrop-blur transition group-hover:-rotate-45 group-hover:bg-sun group-hover:text-brand-950">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </span>
                    <div class="relative">
                        @if ($price)
                            <span class="chip bg-sun text-brand-950 shadow">Mulai @rupiah($price)</span>
                        @endif
                        <p @class(['mt-3 font-display font-bold leading-tight', 'text-4xl md:text-5xl' => $i === 0, 'text-2xl' => $i > 0])>{{ $title }}</p>
                        <p class="mt-1.5 max-w-md text-sm text-white/80">{{ $text }}</p>
                        @if ($scenes[$key]['credit'])
                            <p class="mt-3 truncate text-xs text-white/45" title="{{ $scenes[$key]['credit'] }}">{{ $scenes[$key]['credit'] }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= Cara pesan (latar foto kaldera Bromo) ================= --}}
    <section id="cara-pesan" class="container-site mt-24">
        <div class="relative overflow-hidden rounded-[2rem] px-6 py-16 text-white md:px-14 md:py-20">
            <x-foto :src="$scenes['cara-pesan']['url']" alt="Kaldera Bromo" class="absolute inset-0 size-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-950/75 to-brand-950/40"></div>
            <div class="relative">
                <div class="reveal max-w-xl">
                    <p class="section-eyebrow text-sun!">Cara Pesan</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold md:text-5xl">Empat langkah menuju liburanmu</h2>
                </div>
                <div class="mt-10 grid gap-4 md:grid-cols-4">
                    @foreach ([
                        ['kompas', 'Pilih paket', 'Bandingkan destinasi, penginapan, dan harga per orang.'],
                        ['tulis', 'Isi data trip', 'Tanggal berangkat, jumlah peserta, titik jemput, dan add-on.'],
                        ['kartu', 'Bayar DP '.config('wisata.dp_percent').'%', 'Transfer lalu upload bukti. Admin memverifikasi pesananmu.'],
                        ['mobil', 'Berangkat!', 'Lunasi sebelum hari H, tim kami menjemput sesuai jadwal.'],
                    ] as $i => [$icon, $title, $text])
                        <div class="reveal rounded-3xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur-md" style="--delay: {{ $i * 100 }}ms">
                            <div class="flex items-center justify-between">
                                <span class="grid size-11 place-items-center rounded-2xl bg-white/15 text-sun">@include('partials.icon', ['name' => $icon, 'class' => 'size-5'])</span>
                                <span class="font-display text-4xl font-semibold text-sun/90">0{{ $i + 1 }}</span>
                            </div>
                            <p class="mt-4 font-semibold">{{ $title }}</p>
                            <p class="mt-1.5 text-sm text-white/70">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-8 text-xs text-white/45">{{ $scenes['cara-pesan']['credit'] }}</p>
            </div>
        </div>
    </section>

    {{-- ================= Kenapa kami (foto + angka faktual) ================= --}}
    <section class="container-site mt-24 grid items-center gap-12 lg:grid-cols-2">
        <div class="reveal relative">
            <div class="relative h-[460px] overflow-hidden rounded-[2rem] shadow-2xl">
                <x-foto :src="$scenes['kenapa-kami']['url']" alt="Pendaki di kawasan Bromo" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 size-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <p class="absolute bottom-4 left-5 text-xs text-white/60">Pendaki di kawasan Bromo · {{ $scenes['kenapa-kami']['credit'] }}</p>
            </div>
            {{-- Kartu angka melayang di atas foto (angka dari konfigurasi & data, bukan klaim) --}}
            <div class="absolute -right-3 -bottom-8 grid w-64 grid-cols-2 gap-2 rounded-3xl bg-white p-3 shadow-2xl md:-right-8">
                @foreach ([
                    [config('wisata.dp_percent').'%', 'DP saja'],
                    [$stats['destinations'], 'destinasi'],
                    ['24 jam', 'admin WA'],
                    [$stats['kabupaten'], 'kab/kota'],
                ] as $i => [$value, $label])
                    <div @class(['rounded-2xl p-3 text-center', 'bg-sun text-brand-950' => $i === 0, 'bg-brand-50 text-brand-900' => $i > 0])>
                        <p class="font-display text-2xl font-bold">{{ $value }}</p>
                        <p class="text-xs opacity-70">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="reveal">
            <p class="section-eyebrow">Kenapa Explore EastJava</p>
            <h2 class="section-title">Satu tempat untuk semua kebutuhan liburanmu</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['pemandu', 'Pemandu lokal', 'Didampingi pemandu setempat di Bromo, Ijen, dan jalur trekking.'],
                    ['label', 'Harga transparan', 'Harga per jumlah peserta tampil jelas, tanpa biaya tersembunyi.'],
                    ['acak', 'Fleksibel', 'Pilih open trip hemat atau private trip yang bisa diatur sendiri.'],
                    ['kunci', 'Bayar bertahap', 'DP '.config('wisata.dp_percent').'% dulu, pelunasan sebelum berangkat.'],
                    ['mobil', 'Transport termasuk', 'Mobil ber-AC sampai jip 4x4 Bromo sudah masuk harga paket.'],
                    ['chat', 'Respon cepat', 'Admin WhatsApp siap membantu 24 jam.'],
                ] as [$icon, $title, $text])
                    <div class="card flex gap-3 rounded-2xl p-4 transition hover:-translate-y-0.5 hover:border-brand-200">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">@include('partials.icon', ['name' => $icon, 'class' => 'size-5'])</span>
                        <div><p class="font-semibold text-slate-900">{{ $title }}</p><p class="mt-0.5 text-sm text-slate-500">{{ $text }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Waktu terbaik + trip finder (latar foto Kawah Ijen) ================= --}}
    {{-- ================= Waktu terbaik + Trip finder ================= --}}
    <section class="container-site mt-24">
        <div class="reveal flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-eyebrow">Kapan berangkat?</p>
                <h2 class="section-title">Waktu terbaik & trip yang pas</h2>
            </div>
            <div class="flex flex-wrap gap-4 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded bg-brand-600"></span>Terbaik</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded bg-sun"></span>Cukup baik</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded bg-slate-200"></span>Sering hujan</span>
            </div>
        </div>

        {{-- Strip 12 bulan: warna = kondisi cuaca umum, keterangan muncul saat kursor di atasnya --}}
        <div class="reveal mt-8 grid grid-cols-6 gap-2 rounded-3xl bg-white p-3 shadow-sm ring-1 ring-slate-100 sm:grid-cols-12">
            @foreach (config('wisata.seasons') as [$month, $level, $note])
                <div title="{{ $note }}" @class([
                    'cursor-help rounded-2xl px-2 py-3 text-center transition hover:-translate-y-0.5',
                    'bg-brand-600 text-white' => $level === 3,
                    'bg-sun text-brand-950' => $level === 2,
                    'bg-slate-100 text-slate-500' => $level === 1,
                ])>
                    <p class="text-sm font-bold">{{ $month }}</p>
                    <p class="text-xs opacity-80">{{ [1 => 'Hujan', 2 => 'Cukup', 3 => 'Terbaik'][$level] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-4 grid gap-4 lg:grid-cols-2">
            {{-- Foto besar + ringkasan musim --}}
            <div class="reveal relative flex min-h-[460px] flex-col justify-end overflow-hidden rounded-3xl bg-brand-900 p-6 text-white shadow-lg md:p-8">
                <x-foto :src="$scenes['musim']['url']" alt="Kawah Ijen" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 size-full object-cover" />
                <span class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-black/5"></span>
                <span class="absolute top-5 left-5 rounded-full bg-black/40 px-3 py-1 text-xs text-white/80 backdrop-blur inline-flex items-center gap-1">@include('partials.icon', ['name' => 'pin', 'class' => 'size-3'])&nbsp;Kawah Ijen, Banyuwangi–Bondowoso</span>
                <div class="relative">
                    <p class="font-display text-3xl font-bold leading-tight">Kemarau, Mei – Oktober</p>
                    <p class="mt-2 max-w-lg text-sm text-white/80">Paling aman untuk sunrise Bromo, pendakian Ijen & Semeru, dan snorkeling. Musim hujan tetap bisa, savana dan bukit justru menghijau.</p>
                    <ul class="mt-5 grid gap-2 sm:grid-cols-2">
                        @foreach ([
                            ['Sunrise Bromo', 'Jun – Sep'],
                            ['Blue fire Ijen', 'Jul – Sep'],
                            ['Savana Baluran kuning', 'Jul – Okt'],
                            ['Bukit Teletubbies hijau', 'Jan – Apr'],
                        ] as [$what, $when])
                            <li class="flex items-center justify-between gap-3 rounded-xl bg-white/10 px-4 py-2.5 text-sm ring-1 ring-white/15 backdrop-blur">
                                <span class="font-semibold">{{ $what }}</span>
                                <span class="text-xs text-sun">{{ $when }}</span>
                            </li>
                        @endforeach
                    </ul>
                    @if ($scenes['musim']['credit'])
                        <p class="mt-4 truncate text-xs text-white/45">{{ $scenes['musim']['credit'] }}</p>
                    @endif
                </div>
            </div>

        {{-- Trip finder: 3 langkah, dikirim sebagai filter GET ke katalog paket.
             Jumlah paket yang cocok dihitung langsung di browser (data-finder, lihat app.js). --}}
        <form action="{{ route('paket.index') }}" method="GET" data-finder data-packages='@json($finderData)'
              class="reveal flex flex-col rounded-3xl bg-white p-6 text-slate-900 shadow-xl ring-1 ring-slate-100 md:p-8" style="--delay: 80ms">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="section-eyebrow">Trip finder</p>
                    <h2 class="font-display text-2xl font-bold tracking-tight md:text-3xl">Temukan trip yang pas</h2>
                </div>
                <button type="reset" class="mt-1 min-h-10 shrink-0 rounded-full px-3 py-1.5 text-xs font-semibold text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">Atur ulang</button>
            </div>

            {{-- 1. Suasana: petak ikon --}}
            <p class="mt-6 flex items-center gap-2 text-sm font-bold text-slate-700"><span class="grid size-6 place-items-center rounded-full bg-brand-600 text-xs text-white">1</span>Suasana yang kamu cari</p>
            <div class="mt-3 grid grid-cols-3 gap-2">
                @foreach ([
                    'gunung-kawah' => ['gunung', 'Gunung & kawah'], 'air-terjun' => ['air-terjun', 'Air terjun'], 'pantai' => ['pantai', 'Pantai'],
                    'pulau-snorkeling' => ['snorkeling', 'Snorkeling'], 'danau-telaga' => ['danau', 'Danau'], 'savana-taman-nasional' => ['savana', 'Savana'],
                ] as $value => [$icon, $text])
                    <label class="cursor-pointer">
                        <input type="radio" name="kategori" value="{{ $value }}" class="peer sr-only">
                        <span class="flex h-full flex-col items-center gap-1 rounded-2xl border border-slate-200 bg-slate-50 px-2 py-3 text-center transition hover:border-brand-300 hover:bg-white peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:ring-2 peer-checked:ring-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400">
                            <span class="text-brand-700">@include('partials.icon', ['name' => $icon, 'class' => 'size-6', 'stroke' => 1.6])</span>
                            <span class="text-xs font-semibold text-slate-700">{{ $text }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

            {{-- 2. Durasi: tombol segmen --}}
            <p class="mt-6 flex items-center gap-2 text-sm font-bold text-slate-700"><span class="grid size-6 place-items-center rounded-full bg-brand-600 text-xs text-white">2</span>Berapa lama?</p>
            <div class="mt-3 grid grid-cols-4 gap-1 rounded-2xl bg-slate-100 p-1">
                @foreach (['1' => '1 hari', '2' => '2H1M', '3' => '3H2M', '4' => '4 hari+'] as $value => $text)
                    <label class="cursor-pointer">
                        <input type="radio" name="durasi" value="{{ $value }}" class="peer sr-only">
                        <span class="block rounded-xl py-2.5 text-center text-sm font-semibold text-slate-500 transition hover:text-slate-800 peer-checked:bg-white peer-checked:text-brand-700 peer-checked:shadow peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400">{{ $text }}</span>
                    </label>
                @endforeach
            </div>

            {{-- 3. Gaya perjalanan: dua kartu dengan harga mulai --}}
            <p class="mt-6 flex items-center gap-2 text-sm font-bold text-slate-700"><span class="grid size-6 place-items-center rounded-full bg-brand-600 text-xs text-white">3</span>Gaya perjalanan</p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                @foreach ([
                    'open' => ['grup', 'Open trip', 'Gabung rombongan'],
                    'private' => ['kunci', 'Private trip', 'Rombongan sendiri'],
                ] as $value => [$icon, $title, $text])
                    <label class="cursor-pointer">
                        <input type="radio" name="tipe" value="{{ $value }}" class="peer sr-only">
                        <span class="flex h-full items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-3 transition hover:border-brand-300 hover:bg-white peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:ring-2 peer-checked:ring-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white text-brand-700 shadow-sm">@include('partials.icon', ['name' => $icon, 'class' => 'size-5'])</span>
                            <span>
                                <span class="block text-sm font-bold text-slate-800">{{ $title }}</span>
                                <span class="block text-xs text-slate-500">{{ $text }}</span>
                                <span class="block text-xs font-semibold text-brand-700">mulai @rupiah($startPrices[$value])</span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>

            {{-- Hasil: jumlah paket cocok + tombol --}}
            <div class="mt-auto pt-6">
                <div class="flex items-center justify-between gap-4 rounded-2xl bg-brand-950 p-3 pl-5 text-white">
                    <div>
                        <p class="text-sm"><strong class="font-display text-2xl" data-finder-count>{{ $finderData->count() }}</strong> paket cocok</p>
                        <p class="text-xs text-white/60" data-finder-note>Mulai @rupiah($finderData->min('p'))</p>
                    </div>
                    <button class="btn shrink-0 rounded-xl bg-sun px-5 py-3 font-bold text-brand-950 hover:brightness-105" data-finder-submit>
                        Lihat paket
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </button>
                </div>
                <p class="mt-3 text-center text-xs text-slate-400">Tidak ketemu yang pas? <a href="{{ route('kontak', ['keperluan' => 'custom']) }}" class="font-semibold text-brand-700 hover:underline">Minta trip custom</a></p>
            </div>
        </form>
        </div>
    </section>

    {{-- ================= Ulasan ================= --}}
    @if ($reviews->isNotEmpty())
        <section class="container-site mt-24">
            <div class="reveal text-center">
                <p class="section-eyebrow">Ulasan</p>
                <h2 class="section-title">Ulasan setelah trip</h2>
                <p class="mt-3 text-sm text-slate-500">Situs ini adalah proyek demo: ulasan di bawah berasal dari data contoh, bukan pelanggan sungguhan.</p>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($reviews->take(3) as $review)
                    <figure class="reveal card rounded-3xl p-6" style="--delay: {{ $loop->index * 80 }}ms">
                        @include('partials.stars', ['rating' => $review->rating])
                        <blockquote class="mt-4 font-display text-lg leading-relaxed text-slate-800">“{{ $review->comment }}”</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-4">
                            @include('partials.avatar', ['user' => $review->user])
                            <div class="text-sm">
                                <p class="font-semibold text-slate-900">{{ $review->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $review->package->name }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= Artikel ================= --}}
    @if ($articles->isNotEmpty())
        <section class="container-site mt-24">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="reveal">
                    <p class="section-eyebrow">Tips & Artikel</p>
                    <h2 class="section-title">Persiapan sebelum berangkat</h2>
                </div>
                <a href="{{ route('artikel.index') }}" class="btn btn-secondary rounded-full">Semua artikel →</a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($articles as $article)
                    <div class="reveal h-full" style="--delay: {{ $loop->index * 80 }}ms">@include('partials.article-card', ['article' => $article])</div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= FAQ ================= --}}
    <section class="container-site mt-24 grid gap-10 lg:grid-cols-[1fr_1.4fr]">
        <div class="reveal">
            <p class="section-eyebrow">FAQ</p>
            <h2 class="section-title">Pertanyaan yang sering ditanyakan</h2>
            <p class="mt-4 text-slate-500">Belum terjawab? <a href="{{ route('kontak') }}" class="font-semibold text-brand-700 underline">Kirim pesan</a> atau chat admin lewat WhatsApp.</p>
        </div>
        <div class="reveal space-y-3">
            @include('partials.faq', ['limit' => 5])
        </div>
    </section>

    {{-- Ajakan terakhir --}}
    <section class="container-site mt-24 text-center">
        <div class="reveal mx-auto max-w-2xl">
            <h2 class="font-display text-4xl font-semibold text-slate-900 md:text-5xl">Siap menyambut <span class="text-brand-600">matahari pertama</span> di Jawa?</h2>
            <p class="mt-4 text-slate-500">Pesan sekarang, bayar DP {{ config('wisata.dp_percent') }}% saja. Pertanyaan? WhatsApp {{ config('wisata.phone') }}.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('paket.index') }}" class="btn btn-primary btn-lg rounded-full">Mulai pesan paket</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-secondary btn-lg rounded-full">Buat akun gratis</a>
                @endguest
            </div>
        </div>
    </section>
@endsection
