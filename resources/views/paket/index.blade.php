@extends('layouts.site')

@section('title', 'Paket Wisata')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Paket Wisata',
        'title' => 'Pilih paket, <span class="text-brand-600">sisanya kami urus.</span>',
        'subtitle' => 'Open trip: gabung peserta lain dengan harga flat. Private trip: rombongan sendiri, makin ramai makin murah. Semua harga per orang dan sudah termasuk transport, tiket masuk, serta penginapan (untuk paket menginap). Harga estimasi, bisa berubah saat musim libur.',
    ])

    <section class="container-site">
        {{-- Tab jenis trip --}}
        <div class="mb-4 flex flex-wrap gap-2">
            @foreach (['' => 'Semua', 'open' => 'Open Trip', 'private' => 'Private Trip'] as $value => $label)
                <a href="{{ route('paket.index', array_merge(request()->except(['tipe', 'page']), $value ? ['tipe' => $value] : [])) }}"
                   class="rounded-full px-5 py-2 text-sm font-semibold {{ (string) request('tipe') === $value ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">{{ $label }}</a>
            @endforeach
        </div>
        <form method="GET" class="card grid gap-3 rounded-3xl p-4 md:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_1fr_auto]">
            <input type="hidden" name="tipe" value="{{ request('tipe') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari paket atau destinasi (mis. Ijen)…" class="input">
            <select name="durasi" class="input">
                <option value="">Semua durasi</option>
                @foreach ([1 => '1 hari', 2 => '2 hari 1 malam', 3 => '3 hari 2 malam', 4 => '4 hari atau lebih'] as $value => $label)
                    <option value="{{ $value }}" @selected((string) request('durasi') === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="kategori" class="input">
                <option value="">Semua tema</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="budget" class="input">
                <option value="">Semua budget</option>
                @foreach ([500000 => '≤ Rp500 rb', 1500000 => '≤ Rp1,5 jt', 3000000 => '≤ Rp3 jt'] as $value => $label)
                    <option value="{{ $value }}" @selected((string) request('budget') === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="urut" class="input">
                <option value="">Rekomendasi</option>
                <option value="termurah" @selected(request('urut') === 'termurah')>Termurah</option>
                <option value="termahal" @selected(request('urut') === 'termahal')>Termahal</option>
                <option value="rating" @selected(request('urut') === 'rating')>Rating tertinggi</option>
            </select>
            <div class="flex gap-2">
                <button class="btn btn-primary flex-1">Cari</button>
                @if (request()->hasAny(['q', 'durasi', 'kategori', 'budget', 'urut']))
                    <a href="{{ route('paket.index') }}" class="btn btn-secondary" title="Reset">✕</a>
                @endif
            </div>
        </form>

        <p class="mt-8 mb-4 text-sm text-slate-500"><strong class="text-slate-800">{{ $packages->total() }}</strong> paket ditemukan</p>
        @if ($packages->isEmpty())
            <div class="card rounded-3xl p-12 text-center text-slate-500">Belum ada paket yang cocok. Coba longgarkan filter.</div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($packages as $package)
                    @include('partials.package-card', ['package' => $package])
                @endforeach
            </div>
            <div class="mt-10">{{ $packages->links() }}</div>
        @endif
    </section>
@endsection
