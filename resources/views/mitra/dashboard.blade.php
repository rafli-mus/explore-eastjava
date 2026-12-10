@extends('layouts.panel')

@section('title', 'Dashboard Mitra')

@section('content')
    <div class="relative overflow-hidden rounded-3xl bg-ocean p-6 text-white sm:p-8">
        <p class="text-sm text-white/60">{{ now()->translatedFormat('l, j F Y') }} · Mitra {{ $partner->typeLabel() }}</p>
        <h2 class="mt-1 font-display text-2xl font-semibold sm:text-3xl">Halo, {{ $partner->name }}</h2>
        <p class="mt-2 max-w-xl text-white/70">
            @if ($jumlahBaru > 0)
                Ada {{ $jumlahBaru }} tugas baru yang menunggu tanggapan Anda.
            @else
                Semua tugas sudah ditanggapi. Terima kasih!
            @endif
        </p>
        <a href="{{ route('mitra.tasks.index', ['status' => 'baru']) }}" class="btn btn-sun mt-5 rounded-full">Lihat tugas baru</a>
    </div>

    <div class="mt-6 grid grid-cols-3 gap-3 sm:gap-4">
        @include('partials.stat', ['label' => 'Tugas baru', 'value' => $jumlahBaru, 'icon' => 'M12 8v5m0 3h.01M10.3 3.9 2.6 17a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z', 'tone' => 'amber'])
        @include('partials.stat', ['label' => 'Keberangkatan hari ini', 'value' => $hariIni->count(), 'icon' => 'M12 6v6l4 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z', 'tone' => 'sky'])
        @include('partials.stat', ['label' => 'Selesai bulan ini', 'value' => $selesaiBulanIni, 'icon' => 'm5 13 4 4L19 7', 'tone' => 'brand'])
    </div>

    <section class="mt-8">
        <h3 class="font-display text-xl font-semibold text-slate-900">Hari ini</h3>
        <div class="mt-3 space-y-4">
            @forelse ($hariIni as $grup)
                @include('mitra.partials.keberangkatan', ['grup' => $grup])
            @empty
                <p class="card p-6 text-center text-sm text-slate-400">Tidak ada tugas hari ini.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-8">
        <div class="flex items-center justify-between">
            <h3 class="font-display text-xl font-semibold text-slate-900">Mendatang</h3>
            <a href="{{ route('mitra.tasks.index') }}" class="text-sm font-semibold text-brand-700">Semua tugas →</a>
        </div>
        <div class="mt-3 space-y-4">
            @forelse ($mendatang as $grup)
                @include('mitra.partials.keberangkatan', ['grup' => $grup])
            @empty
                <p class="card p-6 text-center text-sm text-slate-400">Belum ada tugas mendatang.</p>
            @endforelse
        </div>
    </section>
@endsection
