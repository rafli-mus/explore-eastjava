@extends('layouts.site')

@section('title', 'Destinasi Wisata Banyuwangi')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Katalog Destinasi',
        'title' => 'Semua wisata Banyuwangi, <span class="text-brand-600">besar maupun kecil.</span>',
        'subtitle' => 'Cari berdasarkan kategori, kecamatan, atau harga tiket. Klik penanda di peta untuk melihat detailnya.',
    ])

    <section class="container-site">
        {{-- Filter --}}
        <form method="GET" class="card grid gap-3 rounded-3xl p-4 md:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_1fr_auto]">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, kecamatan, kata kunci…" class="input">
            <select name="kategori" class="input">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="kecamatan" class="input">
                <option value="">Semua kecamatan</option>
                @foreach ($kecamatans as $kecamatan)
                    <option value="{{ $kecamatan }}" @selected(request('kecamatan') === $kecamatan)>{{ $kecamatan }}</option>
                @endforeach
            </select>
            <select name="jenis" class="input">
                <option value="">Semua jenis</option>
                <option value="populer" @selected(request('jenis') === 'populer')>Populer</option>
                <option value="tersembunyi" @selected(request('jenis') === 'tersembunyi')>Hidden gem</option>
                <option value="luar" @selected(request('jenis') === 'luar')>Bromo (add-on)</option>
            </select>
            <select name="tiket" class="input">
                <option value="">Semua harga tiket</option>
                <option value="gratis" @selected(request('tiket') === 'gratis')>Gratis</option>
                <option value="murah" @selected(request('tiket') === 'murah')>≤ Rp10.000</option>
            </select>
            <div class="flex gap-2">
                <button class="btn btn-primary flex-1">Terapkan</button>
                @if (request()->hasAny(['q', 'kategori', 'kecamatan', 'jenis', 'tiket']))
                    <a href="{{ route('destinasi.index') }}" class="btn btn-secondary" title="Reset">✕</a>
                @endif
            </div>
        </form>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_420px]">
            <div>
                <p class="mb-4 text-sm text-slate-500">Menampilkan <strong class="text-slate-800">{{ $destinations->total() }}</strong> destinasi</p>
                @if ($destinations->isEmpty())
                    <div class="card rounded-3xl p-12 text-center text-slate-500">Tidak ada destinasi yang cocok. Coba ubah filter.</div>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($destinations as $destination)
                            @include('partials.destination-card', ['destination' => $destination, 'height' => 'h-72'])
                        @endforeach
                    </div>
                    <div class="mt-8">{{ $destinations->links() }}</div>
                @endif
            </div>

            {{-- Peta (Leaflet + OpenStreetMap) --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="card overflow-hidden rounded-3xl">
                    <div id="map" data-map='@json($mapPoints)' class="h-[420px] lg:h-[calc(100vh-8rem)]"></div>
                </div>
                <p class="mt-2 text-xs text-slate-400">Peta © OpenStreetMap contributors. Titik lokasi perkiraan.</p>
            </aside>
        </div>
    </section>
@endsection
