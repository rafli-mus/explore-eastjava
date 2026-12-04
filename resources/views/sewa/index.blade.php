@extends('layouts.site')

@section('title', 'Sewa Mobil + Driver')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Sewa Mobil',
        'title' => 'Jelajah sesuka hati, <span class="text-brand-600">driver lokal yang menyetir.</span>',
        'subtitle' => 'Harga per hari (12 jam), sudah termasuk driver dan BBM dalam kota. Luar kota, tiket masuk, parkir, dan makan driver menyesuaikan rute. Harga estimasi.',
    ])

    <section class="container-site">
        <form method="GET" class="mb-8 flex flex-wrap gap-2">
            <a href="{{ route('sewa.index') }}" class="rounded-full px-5 py-2 text-sm font-semibold {{ ! request('tipe') ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">Semua</a>
            @foreach ($types as $value => $label)
                <a href="{{ route('sewa.index', ['tipe' => $value]) }}" class="rounded-full px-5 py-2 text-sm font-semibold {{ request('tipe') === $value ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">{{ $label }}</a>
            @endforeach
        </form>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($vehicles as $vehicle)
                <article class="card flex flex-col overflow-hidden rounded-3xl">
                    @if ($vehicle->photoUrl())
                        <img src="{{ $vehicle->photoUrl() }}" alt="{{ $vehicle->name }}" class="h-48 w-full object-cover">
                    @else
                        <div class="grid h-48 place-items-center bg-gradient-to-br from-brand-50 to-amber-50">
                            <svg class="h-24 text-brand-700/70" viewBox="0 0 64 32" fill="currentColor"><path d="M10 22h44v4H10zM12 22l5-10h26l9 10z" opacity=".25"/><path d="M8 20 13 9a3 3 0 0 1 2.7-1.8h22a3 3 0 0 1 2.2 1L49 18l7 1.4A3 3 0 0 1 58 22v3a1 1 0 0 1-1 1h-4a5 5 0 0 0-10 0H21a5 5 0 0 0-10 0H7a1 1 0 0 1-1-1v-3a2 2 0 0 1 2-2Zm8-10-3 7h12v-7Zm12 0v7h15l-6-7Z"/><circle cx="16" cy="26" r="3.5"/><circle cx="48" cy="26" r="3.5"/></svg>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center gap-2">
                            <span class="chip bg-brand-50 text-brand-700">{{ $vehicle->typeLabel() }}</span>
                            <span class="chip bg-slate-100 text-slate-600">{{ $vehicle->capacity }} penumpang</span>
                        </div>
                        <h2 class="mt-3 font-display text-2xl font-semibold text-slate-900">{{ $vehicle->name }}</h2>
                        <p class="mt-2 text-sm text-slate-500">{{ $vehicle->description }}</p>
                        <div class="mt-auto flex items-end justify-between pt-6">
                            <p class="font-display text-2xl font-semibold text-brand-700">@rupiah($vehicle->price_per_day)<span class="font-sans text-xs font-normal text-slate-400"> /hari</span></p>
                            <a href="{{ route('kontak', ['keperluan' => 'sewa', 'mobil' => $vehicle->id]) }}#form" class="btn btn-primary btn-sm rounded-full">Sewa</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card col-span-full rounded-3xl p-12 text-center text-slate-500">Belum ada armada untuk tipe ini.</div>
            @endforelse
        </div>

        <div class="card mt-10 grid gap-6 rounded-3xl p-8 md:grid-cols-3">
            @foreach ([['Termasuk', 'Driver lokal, BBM dalam kota, mobil bersih ber-AC.'], ['Belum termasuk', 'Tiket wisata, parkir, tol, makan & penginapan driver di luar kota.'], ['Cara sewa', 'Isi form kontak (keperluan: sewa mobil). Admin konfirmasi via WhatsApp.']] as [$title, $text])
                <div><p class="font-display text-lg font-semibold text-slate-900">{{ $title }}</p><p class="mt-1 text-sm text-slate-500">{{ $text }}</p></div>
            @endforeach
        </div>
    </section>
@endsection
