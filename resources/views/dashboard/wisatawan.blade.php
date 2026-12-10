@extends('layouts.panel')

@section('title', 'Dashboard')

@section('content')
    <div class="relative overflow-hidden rounded-3xl bg-ocean p-8 text-white">
        <p class="text-sm text-white/60">{{ now()->translatedFormat('l, j F Y') }}</p>
        <h2 class="mt-1 font-display text-3xl font-semibold">Halo, {{ Str::before(auth()->user()->name, ' ') }}! Mau ke mana kali ini?</h2>
        <p class="mt-2 max-w-xl text-white/70">Kamu sudah menjelajahi {{ $visited->count() }} destinasi bersama kami.</p>
        <a href="{{ route('paket.index') }}" class="btn btn-sun mt-6 rounded-full">Cari paket wisata</a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        @include('partials.stat', ['label' => 'Total pesanan', 'value' => $stats['total'], 'icon' => 'M8 3v4m8-4v4M4 9h16M5 5h14v15H5z', 'tone' => 'brand'])
        @include('partials.stat', ['label' => 'Trip mendatang', 'value' => $stats['upcoming'], 'icon' => 'M12 21s-7-6.3-7-11a7 7 0 1 1 14 0c0 4.7-7 11-7 11Z', 'tone' => 'sky'])
        @include('partials.stat', ['label' => 'Trip selesai', 'value' => $stats['done'], 'icon' => 'm5 13 4 4L19 7', 'tone' => 'violet'])
        @include('partials.stat', ['label' => 'Menunggu pembayaran', 'value' => $stats['unpaid'], 'icon' => 'M3 7h18v10H3zM3 10h18', 'tone' => 'amber'])
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between p-6 pb-3">
                <h3 class="font-display text-xl font-semibold text-slate-900">Trip mendatang</h3>
                <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-brand-700">Semua pesanan →</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($upcoming as $order)
                    <li class="flex flex-wrap items-center gap-4 px-6 py-4">
                        <x-cover :src="$order->package->coverUrl()" alt="" class="size-16 shrink-0 rounded-2xl" />
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $order->package->name }}</p>
                            <p class="text-sm text-slate-500">{{ $order->travel_date->translatedFormat('l, j F Y') }} · {{ $order->pax }} orang · H-{{ today()->diffInDays($order->travel_date) }}</p>
                        </div>
                        <x-status-badge :status="$order->status" :label="$order->statusLabel()" />
                        <a href="{{ route('orders.show', $order) }}" class="btn {{ $order->canUploadPayment() ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $order->canUploadPayment() ? 'Bayar' : 'Detail' }}</a>
                    </li>
                @empty
                    <li class="px-6 py-12 text-center text-sm text-slate-400">Belum ada trip terjadwal. <a href="{{ route('paket.index') }}" class="font-semibold text-brand-700">Rencanakan sekarang →</a></li>
                @endforelse
            </ul>
        </div>

        <div class="space-y-6">
            @if ($toReview->isNotEmpty())
                <div class="card p-6">
                    <h3 class="font-display text-xl font-semibold text-slate-900">Beri ulasan</h3>
                    <ul class="mt-3 space-y-2">
                        @foreach ($toReview as $order)
                            <li><a href="{{ route('orders.show', $order) }}#ulasan" class="flex items-center justify-between rounded-xl bg-amber-50 px-3 py-2 text-sm text-amber-900 hover:bg-amber-100"><span class="truncate">{{ $order->package->name }}</span><span>★</span></a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card p-6">
                <h3 class="font-display text-xl font-semibold text-slate-900">Jejak perjalananmu</h3>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @forelse ($visited as $destination)
                        <a href="{{ route('destinasi.show', $destination) }}" class="chip bg-brand-50 text-brand-800 hover:bg-brand-100">{{ $destination->name }}</a>
                    @empty
                        <p class="text-sm text-slate-400">Destinasi dari trip yang selesai akan muncul di sini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if ($recommended->isNotEmpty())
        <h3 class="mt-10 font-display text-2xl font-semibold text-slate-900">Rekomendasi untukmu</h3>
        <div class="mt-4 grid gap-6 md:grid-cols-3">
            @foreach ($recommended as $package)
                @include('partials.package-card', ['package' => $package])
            @endforeach
        </div>
    @endif
@endsection
