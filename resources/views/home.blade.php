@extends('layouts.site')

@section('title', 'Paket Wisata Banyuwangi & Bromo')
@section('overlay_nav', true)

@section('content')
    {{-- ================= Hero foto layar penuh ================= --}}
    <section class="relative flex min-h-[92vh] items-end overflow-hidden bg-brand-950 text-white">
        {{-- Slideshow foto (berganti tiap 6 detik, diatur app.js) --}}
        <div data-slideshow class="absolute inset-0">
            @forelse ($slides as $slide)
                <img src="{{ $slide->photoUrl() }}" alt="{{ $slide->name }}" data-slide="{{ $slide->name }}"
                     @class(['absolute inset-0 size-full object-cover transition-opacity duration-[1500ms]', 'animate-ken-burns opacity-100' => $loop->first, 'opacity-0' => ! $loop->first])>
            @empty
                @if ($hero?->photo)
                    <img src="{{ $hero->photoUrl() }}" alt="{{ $hero->name }}" class="absolute inset-0 size-full animate-ken-burns object-cover">
                @endif
            @endforelse
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/40 to-brand-950/30"></div>

        <div class="container-site relative pt-32 pb-14">
            <p class="section-eyebrow animate-fade-up text-sun!">
                <span class="size-2 animate-pulse-dot rounded-full bg-sun"></span>
                The Sunrise of Java
            </p>
            <h1 class="mt-4 max-w-4xl animate-fade-up font-display text-5xl leading-[1.1] font-bold tracking-tight [animation-delay:100ms] md:text-7xl">
                Jelajahi Banyuwangi,
                {{-- block + padding bawah supaya ekor huruf (g, p) tidak terpotong oleh background-clip --}}
                <span class="text-gradient block pb-2">dari kawah sampai karang.</span>
            </h1>
            <p class="mt-6 max-w-2xl animate-fade-up text-lg text-white/80 [animation-delay:200ms]">
                Paket wisata lengkap ke {{ $stats['destinations'] }} destinasi, dari Kawah Ijen dan Pulau Merah sampai air terjun tersembunyi di lereng Raung.
                Penginapan, transport, tiket, dan pemandu sudah termasuk. Mau sekalian ke Bromo? Tinggal tambah ekstensinya.
            </p>

            {{-- Pencarian cepat --}}
            <form action="{{ route('paket.index') }}" method="GET" class="mt-10 grid max-w-4xl animate-fade-up gap-2 rounded-3xl bg-white p-2 text-slate-800 shadow-2xl shadow-black/30 [animation-delay:300ms] md:grid-cols-[1.4fr_1fr_1fr_auto]">
                <label class="rounded-2xl px-4 py-2.5 hover:bg-slate-50">
                    <span class="block text-[11px] font-bold tracking-wider text-slate-400 uppercase">Mau ke mana?</span>
                    <input type="text" name="q" placeholder="Ijen, snorkeling, Pulau Merah…" class="w-full bg-transparent text-sm font-semibold placeholder:font-normal placeholder:text-slate-400 focus:outline-none">
                </label>
                <label class="rounded-2xl px-4 py-2.5 hover:bg-slate-50">
                    <span class="block text-[11px] font-bold tracking-wider text-slate-400 uppercase">Durasi</span>
                    <select name="durasi" class="w-full bg-transparent text-sm font-semibold focus:outline-none">
                        <option value="">Semua durasi</option>
                        <option value="1">1 hari</option>
                        <option value="2">2 hari 1 malam</option>
                        <option value="3">3 hari 2 malam</option>
                        <option value="4">4 hari atau lebih</option>
                    </select>
                </label>
                <label class="rounded-2xl px-4 py-2.5 hover:bg-slate-50">
                    <span class="block text-[11px] font-bold tracking-wider text-slate-400 uppercase">Budget / orang</span>
                    <select name="budget" class="w-full bg-transparent text-sm font-semibold focus:outline-none">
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
                            <button type="button" data-slide-dot="{{ $loop->index }}" aria-label="{{ $slide->name }}" @class(['h-1.5 rounded-full transition-all', 'w-8 bg-sun' => $loop->first, 'w-3 bg-white/40' => ! $loop->first])></button>
                        @endforeach
                    </span>
                    <span data-slide-name>{{ $slides->first()->name }}</span>
                </div>
            @endif

            <div class="mt-10 grid max-w-3xl grid-cols-2 gap-6 border-t border-white/15 pt-8 md:grid-cols-4">
                @foreach ([
                    ['value' => $stats['destinations'], 'label' => 'Destinasi'],
                    ['value' => $stats['packages'], 'label' => 'Paket wisata'],
                    ['value' => $stats['kecamatan'], 'label' => 'Kecamatan dijelajahi'],
                    ['value' => $stats['accommodations'], 'label' => 'Penginapan mitra'],
                ] as $stat)
                    <div>
                        <p class="font-display text-4xl font-semibold"><span data-count="{{ $stat['value'] }}" data-decimals="{{ $stat['decimals'] ?? 0 }}">0</span></p>
                        <p class="mt-1 text-sm text-white/60">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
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
        <div class="mt-8 flex snap-x gap-4 overflow-x-auto pb-4 [scrollbar-width:thin]">
            @foreach ($categories as $category)
                @continue($category->destinations_count === 0)
                <a href="{{ route('destinasi.index', ['kategori' => $category->slug]) }}" class="group relative h-80 w-60 shrink-0 snap-start overflow-hidden rounded-3xl bg-brand-800">
                    @if ($categoryPhotos->get($category->id))
                        <img src="{{ $categoryPhotos->get($category->id) }}" alt="{{ $category->name }}" loading="lazy" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-110">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
                    <span class="absolute top-4 left-4 rounded-full bg-white/20 px-3 py-1 text-xs font-bold text-white backdrop-blur">{{ $category->destinations_count }} tempat</span>
                    <div class="absolute inset-x-5 bottom-5 text-white">
                        <p class="font-display text-2xl leading-tight font-bold">{{ $category->name }}</p>
                        <p class="mt-2 inline-flex items-center gap-1 text-sm text-white/70 transition group-hover:gap-2 group-hover:text-sun">Jelajahi <span>→</span></p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= Layanan (bento foto) ================= --}}
    <section class="container-site mt-20">
        <div class="reveal">
            <p class="section-eyebrow">Layanan kami</p>
            <h2 class="section-title">Berangkat dengan cara yang kamu suka</h2>
        </div>
        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:h-[560px] lg:grid-cols-4 lg:grid-rows-2">
            @foreach ([
                ['Open Trip', 'Gabung rombongan, harga flat per orang. Cocok untuk solo traveler & berdua.', route('paket.index', ['tipe' => 'open']), $startPrices['open'], $servicePhotos['open'], 'lg:col-span-2 lg:row-span-2'],
                ['Private Trip', 'Rombongan sendiri, jadwal bebas. Makin ramai makin murah.', route('paket.index', ['tipe' => 'private']), $startPrices['private'], $servicePhotos['private'], 'lg:col-span-2'],
                ['Sewa Mobil + Driver', 'Avanza sampai Hiace & Jeep 4x4.', route('sewa.index'), null, $servicePhotos['sewa'], ''],
                ['Trip Custom', 'Study tour, gathering, antar jemput bandara.', route('kontak', ['keperluan' => 'custom']), null, $servicePhotos['custom'], ''],
            ] as $i => [$title, $text, $url, $price, $img, $span])
                <a href="{{ $url }}" class="reveal group relative min-h-64 overflow-hidden rounded-3xl bg-brand-800 {{ $span }}" style="--delay: {{ $i * 80 }}ms">
                    @if ($img)
                        <img src="{{ $img }}" alt="{{ $title }}" loading="lazy" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/30 to-transparent"></div>
                    <div class="absolute inset-x-6 bottom-6 text-white">
                        @if ($price)
                            <span class="chip bg-sun text-brand-950">Mulai @rupiah($price)</span>
                        @endif
                        <p @class(['mt-3 font-display font-bold leading-tight', 'text-4xl' => $i === 0, 'text-2xl' => $i > 0])>{{ $title }}</p>
                        <p class="mt-1 max-w-md text-sm text-white/75">{{ $text }}</p>
                    </div>
                    <span class="absolute top-5 right-5 grid size-11 place-items-center rounded-full bg-white/20 text-white backdrop-blur transition group-hover:rotate-[-45deg] group-hover:bg-sun group-hover:text-brand-950">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </span>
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

    {{-- ================= Cara pesan ================= --}}
    <section id="cara-pesan" class="container-site mt-24">
        <div class="relative overflow-hidden rounded-[2rem] bg-ocean px-6 py-14 text-white md:px-14">
            <div class="reveal max-w-xl">
                <p class="section-eyebrow text-sun!">Cara Pesan</p>
                <h2 class="mt-2 font-display text-3xl font-semibold md:text-4xl">Empat langkah menuju liburanmu</h2>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-4">
                @foreach ([
                    ['Pilih paket', 'Bandingkan destinasi, penginapan, dan harga per orang.'],
                    ['Isi data trip', 'Tanggal berangkat, jumlah peserta, titik jemput, dan add-on seperti Bromo.'],
                    ['Bayar DP '.config('wisata.dp_percent').'%', 'Transfer lalu upload bukti. Admin memverifikasi dan pesanan terkonfirmasi.'],
                    ['Berangkat!', 'Lunasi sebelum hari H, tim kami menjemput sesuai jadwal.'],
                ] as $i => [$title, $text])
                    <div class="reveal rounded-3xl bg-white/[0.06] p-6 ring-1 ring-white/10" style="--delay: {{ $i * 100 }}ms">
                        <span class="font-display text-5xl font-semibold text-sun/90">0{{ $i + 1 }}</span>
                        <p class="mt-4 font-semibold">{{ $title }}</p>
                        <p class="mt-1.5 text-sm text-white/65">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Kenapa kami ================= --}}
    <section class="container-site mt-24 grid items-center gap-12 lg:grid-cols-2">
        <div class="reveal grid grid-cols-2 gap-4">
            @foreach ($gallery->take(4) as $photo)
                <img src="{{ $photo->photoUrl() }}" alt="{{ $photo->name }}" loading="lazy" @class(['h-56 w-full rounded-3xl object-cover shadow-sm', 'mt-10' => $loop->odd])>
            @endforeach
        </div>
        <div class="reveal">
            <p class="section-eyebrow">Kenapa Explore EastJava</p>
            <h2 class="section-title">Satu tempat untuk semua kebutuhan liburanmu</h2>
            <div class="mt-8 grid gap-5 sm:grid-cols-2">
                @foreach ([
                    ['Pemandu lokal berpengalaman', 'Warga asli Banyuwangi yang hafal jalur Ijen sampai pantai tersembunyi.'],
                    ['Harga transparan', 'Harga per jumlah peserta tampil jelas, tanpa biaya tersembunyi.'],
                    ['Fleksibel', 'Pilih open trip hemat atau private trip yang bisa diatur sendiri.'],
                    ['Bayar aman & bertahap', 'DP '.config('wisata.dp_percent').'% dulu, pelunasan sebelum berangkat. Semua tercatat.'],
                    ['Armada lengkap', 'Mobil AC, minibus rombongan, sampai jeep 4x4.'],
                    ['Respon cepat', 'Admin WhatsApp siap membantu 24 jam.'],
                ] as [$title, $text])
                    <div class="flex gap-3">
                        <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-sun text-xs font-bold text-brand-950">✓</span>
                        <div><p class="font-semibold text-slate-900">{{ $title }}</p><p class="mt-0.5 text-sm text-slate-500">{{ $text }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Destinasi populer ================= --}}
    <section class="container-site mt-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="reveal">
                <p class="section-eyebrow">Destinasi Populer</p>
                <h2 class="section-title">Ikon wisata Banyuwangi</h2>
            </div>
            <a href="{{ route('destinasi.index') }}" class="btn btn-secondary rounded-full">Semua destinasi & peta →</a>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($popular as $destination)
                <div @class(['reveal h-full', 'sm:col-span-2 sm:row-span-2' => $loop->first]) style="--delay: {{ $loop->index * 60 }}ms">
                    @include('partials.destination-card', ['destination' => $destination, 'height' => $loop->first ? 'h-72 sm:h-full sm:min-h-[36rem]' : 'h-72'])
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= Hidden gems ================= --}}
    @if ($hiddenGems->isNotEmpty())
        <section class="mt-24 bg-white py-20">
            <div class="container-site grid gap-10 lg:grid-cols-[1fr_2fr]">
                <div class="reveal lg:sticky lg:top-28 lg:self-start">
                    <p class="section-eyebrow">Hidden Gems</p>
                    <h2 class="section-title">Wisata kecil yang jarang orang tahu</h2>
                    <p class="mt-4 text-slate-500">Bukan cuma Ijen. Banyuwangi punya puluhan air terjun, pantai sepi, dan desa wisata yang belum ramai. Kami masukkan semuanya ke katalog.</p>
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

    {{-- ================= Ekstensi Bromo ================= --}}
    @if ($bromo)
        <section class="container-site mt-24">
            <div class="reveal relative overflow-hidden rounded-[2rem] text-white">
                <x-cover :src="$bromo->photoUrl()" :alt="$bromo->name" seed="Gunung & Kawah" class="absolute! inset-0 size-full" />
                <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-950/70 to-transparent"></div>
                <div class="relative max-w-xl px-8 py-16 md:px-14 md:py-24">
                    <p class="section-eyebrow text-sun!">Add-on · Probolinggo</p>
                    <h2 class="mt-2 font-display text-4xl font-semibold md:text-5xl">Sekalian sunrise di Bromo?</h2>
                    <p class="mt-4 text-white/80">Tambahkan <strong>Ekstensi Bromo</strong> saat memesan paket apa pun: jeep 4x4, sunrise Penanjakan, kawah Bromo, Pasir Berbisik, dan Bukit Teletubbies. Transfer dari Banyuwangi sudah termasuk.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('paket.index') }}" class="btn btn-sun btn-lg rounded-full">Pilih paket + Bromo</a>
                        <a href="{{ route('destinasi.index', ['jenis' => 'luar']) }}" class="btn btn-ghost-light btn-lg rounded-full">Lihat spot Bromo</a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= Kalender event ================= --}}
    <section class="mt-24 bg-white py-20">
        <div class="container-site">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="section-eyebrow">Banyuwangi Festival</p>
                    <h2 class="section-title">Atur liburanmu bareng festival budaya</h2>
                    <p class="mt-3 max-w-2xl text-slate-500">Banyuwangi punya puluhan agenda budaya setiap tahun. Ini beberapa yang paling ramai; tanggal pasti mengikuti kalender resmi pemerintah daerah.</p>
                </div>
                <a href="{{ route('kontak', ['keperluan' => 'custom']) }}" class="btn btn-secondary rounded-full">Minta paket saat festival →</a>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (config('wisata.events') as $i => [$name, $period, $text, $place])
                    <div class="reveal group card flex h-full gap-4 rounded-3xl p-5 transition hover:border-brand-300" style="--delay: {{ $i * 60 }}ms">
                        <div class="grid size-16 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 text-center text-white">
                            <span class="px-1 text-[10px] leading-tight font-bold tracking-wide uppercase">{{ $period }}</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-display text-lg font-semibold text-slate-900">{{ $name }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $text }}</p>
                            <p class="mt-2 text-xs font-semibold text-brand-700">Kec. {{ $place }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Peta petualangan + cuaca langsung ================= --}}
    <section class="container-site mt-24">
        <div class="reveal flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-eyebrow">Peta petualangan</p>
                <h2 class="section-title">{{ $mapPoints->count() }} titik wisata, satu peta</h2>
                <p class="mt-3 max-w-2xl text-slate-500">Klik titik untuk melihat foto & harga tiket. Pilih kategori untuk menyaring.</p>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-2" data-map-filters="home-map">
            <button type="button" data-map-filter="" class="rounded-full bg-brand-700 px-4 py-2 text-sm font-semibold text-white">Semua</button>
            @foreach ($categoryColors as $name => $color)
                @continue(! $mapPoints->contains('category', $name))
                <button type="button" data-map-filter="{{ $name }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:border-slate-300">
                    <span class="size-2.5 rounded-full" style="background: {{ $color }}"></span>{{ $name }}
                </button>
            @endforeach
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="reveal overflow-hidden rounded-3xl border border-slate-200 shadow-xl shadow-brand-950/10">
                <div id="home-map" data-map="{{ json_encode($mapPoints) }}" class="h-[460px] lg:h-[540px]"></div>
            </div>

            {{-- Cuaca langsung dari Open-Meteo (data asli, diperbarui setiap buka halaman) --}}
            <div class="reveal flex flex-col rounded-3xl bg-gradient-to-br from-brand-700 to-brand-950 p-6 text-white shadow-xl" data-weather="{{ json_encode($weatherSpots) }}" style="--delay: 80ms">
                <p class="flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-sun uppercase">
                    <span class="size-2 animate-pulse-dot rounded-full bg-emerald-400"></span>Cuaca saat ini
                </p>
                <h3 class="mt-2 font-display text-2xl font-bold">Cek dulu sebelum berangkat</h3>
                <ul class="mt-5 flex-1 space-y-3">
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
                <p class="mt-4 text-[11px] text-white/40">Sumber: Open-Meteo.com · angin & suhu real-time</p>
            </div>
        </div>
    </section>

    {{-- ================= Waktu terbaik + trip finder ================= --}}
    <section class="relative mt-24 overflow-hidden bg-brand-950 py-24 text-white">
        @if ($servicePhotos['banner'])
            <img src="{{ $servicePhotos['banner'] }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover opacity-40">
        @endif
        <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-950/80 to-brand-900/60"></div>
        <div class="container-site relative grid gap-8 lg:grid-cols-2">
        {{-- Kalender musim --}}
        <div class="reveal rounded-3xl border border-white/15 bg-white/10 p-6 backdrop-blur-xl md:p-8">
            <p class="section-eyebrow text-sun!">Kapan berangkat?</p>
            <h2 class="font-display text-3xl font-bold tracking-tight">Waktu terbaik berkunjung</h2>
            <p class="mt-2 text-sm text-white/70">Musim kemarau (Mei–Oktober) paling aman untuk pendakian Ijen, savana Baluran, dan snorkeling. Musim hujan tetap bisa, air terjun justru sedang deras.</p>
            <div class="mt-6 grid grid-cols-6 gap-2 sm:grid-cols-12">
                @foreach (config('wisata.seasons') as [$month, $level, $note])
                    <div class="group relative text-center" title="{{ $note }}">
                        <div class="flex h-28 items-end rounded-xl bg-white/10">
                            <div @class([
                                'w-full rounded-xl transition group-hover:opacity-80',
                                'h-1/3 bg-white/40' => $level === 1,
                                'h-2/3 bg-sun' => $level === 2,
                                'h-full bg-gradient-to-t from-brand-500 to-emerald-300' => $level === 3,
                            ])></div>
                        </div>
                        <p class="mt-1.5 text-xs font-semibold text-white/80">{{ $month }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 flex flex-wrap gap-4 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded bg-emerald-400"></span>Terbaik</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded bg-sun"></span>Cukup baik</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded bg-white/40"></span>Sering hujan</span>
            </div>
        </div>

        {{-- Trip finder: 3 langkah, dikirim sebagai filter GET ke katalog paket --}}
        <form action="{{ route('paket.index') }}" method="GET" class="reveal rounded-3xl bg-white p-6 text-slate-900 shadow-2xl shadow-black/30 md:p-8" style="--delay: 80ms">
            <p class="section-eyebrow">Trip finder</p>
            <h2 class="font-display text-3xl font-bold tracking-tight">Temukan trip yang pas dalam 3 klik</h2>

            @foreach ([
                ['kategori', '1', 'Suasana yang kamu cari', [
                    'gunung-kawah' => '⛰️ Gunung & kawah', 'pantai' => '🏖️ Pantai', 'pulau-bawah-laut' => '🤿 Snorkeling',
                    'air-terjun' => '💦 Air terjun', 'hutan-taman-nasional' => '🦌 Safari & hutan', 'budaya-desa-wisata' => '🎭 Budaya',
                ]],
                ['durasi', '2', 'Berapa lama?', ['1' => '1 hari', '2' => '2H1M', '3' => '3H2M', '4' => '4 hari+']],
                ['tipe', '3', 'Gaya perjalanan', ['open' => '👥 Open trip (gabung)', 'private' => '🔒 Private trip']],
            ] as [$field, $step, $label, $options])
                <fieldset class="mt-6">
                    <legend class="flex items-center gap-2 text-sm font-bold text-slate-700">
                        <span class="grid size-6 place-items-center rounded-full bg-brand-600 text-xs text-white">{{ $step }}</span>{{ $label }}
                    </legend>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($options as $value => $text)
                            <label class="cursor-pointer">
                                <input type="radio" name="{{ $field }}" value="{{ $value }}" class="peer sr-only">
                                <span class="inline-block rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-600 transition peer-checked:border-brand-600 peer-checked:bg-brand-600 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-brand-600/30 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 hover:border-brand-300">{{ $text }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <button class="btn btn-primary mt-8 w-full rounded-2xl py-4 text-base">
                Tunjukkan paket yang cocok
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </button>
            <p class="mt-3 text-center text-xs text-slate-400">Tidak ketemu yang pas? <a href="{{ route('kontak', ['keperluan' => 'custom']) }}" class="font-semibold text-brand-700 hover:underline">Minta trip custom</a></p>
        </form>
        </div>
    </section>

    {{-- ================= Ulasan ================= --}}
    @if ($reviews->isNotEmpty())
        <section class="container-site mt-24">
            <div class="reveal text-center">
                <p class="section-eyebrow">Cerita Wisatawan</p>
                <h2 class="section-title">Kata mereka yang sudah berangkat</h2>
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

    {{-- ================= Galeri ================= --}}
    @if ($gallery->count() > 4)
        <section class="mt-24">
            <div class="container-site flex flex-wrap items-end justify-between gap-4">
                <div class="reveal">
                    <p class="section-eyebrow">Galeri</p>
                    <h2 class="section-title">Sekilas keindahan Jawa Timur</h2>
                </div>
                <a href="{{ route('galeri') }}" class="btn btn-secondary rounded-full">Buka galeri →</a>
            </div>
            <div class="mt-10 flex gap-4 overflow-x-auto px-4 pb-2 [scrollbar-width:none] sm:px-8">
                @foreach ($gallery->slice(4) as $photo)
                    <a href="{{ route('destinasi.show', $photo) }}" class="group relative h-72 w-64 shrink-0 overflow-hidden rounded-3xl">
                        <img src="{{ $photo->photoUrl() }}" alt="{{ $photo->name }}" loading="lazy" class="size-full object-cover transition duration-700 group-hover:scale-110">
                        <span class="photo-shade absolute inset-0"></span>
                        <span class="absolute bottom-4 left-4 font-display text-lg font-semibold text-white">{{ $photo->name }}</span>
                    </a>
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
