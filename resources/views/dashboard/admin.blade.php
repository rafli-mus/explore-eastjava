@extends('layouts.panel')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="page-title text-3xl">Halo, {{ Str::before(auth()->user()->name, ' ') }} 👋</h2>
            <p class="mt-1 text-sm text-slate-500">Ringkasan operasional {{ config('wisata.name') }} hari ini.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.packages.create') }}" class="btn btn-secondary">+ Paket baru</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-primary">Laporan</a>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        @include('partials.stat', ['label' => 'Pendapatan bulan ini', 'value' => 'Rp '.number_format($stats['revenue_month'], 0, ',', '.'), 'hint' => 'vs bulan lalu', 'trend' => $stats['revenue_growth'], 'icon' => 'M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6', 'tone' => 'brand'])
        @include('partials.stat', ['label' => 'Trip terkonfirmasi ke depan', 'value' => $stats['upcoming'], 'hint' => 'pesanan', 'icon' => 'M8 3v4m8-4v4M4 9h16M5 5h14v15H5z', 'tone' => 'sky'])
        @include('partials.stat', ['label' => 'Menunggu verifikasi', 'value' => $stats['pending_payments'], 'hint' => 'bukti transfer', 'icon' => 'M3 7h18v10H3zM3 10h18', 'tone' => 'amber'])
        @include('partials.stat', ['label' => 'Wisatawan bulan ini', 'value' => $stats['travelers_month'], 'hint' => $stats['destinations'].' destinasi aktif', 'icon' => 'M16 19v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1M9 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z', 'tone' => 'violet'])
    </div>

    @if ($tugasBermasalah->isNotEmpty())
        <div class="card mt-6 border-amber-200! bg-amber-50/60 p-5 sm:p-6">
            <h3 class="font-display text-lg font-semibold text-amber-900">Tugas mitra perlu perhatian</h3>
            <ul class="mt-3 divide-y divide-amber-200/70">
                @foreach ($tugasBermasalah as $task)
                    <li class="flex flex-wrap items-center gap-3 py-3">
                        <div class="min-w-0 flex-1 text-sm">
                            <p class="font-semibold text-slate-900">{{ $task->order->code }} · {{ $task->partner->name }}</p>
                            <p class="text-slate-600">{{ $task->status === 'ditolak' ? 'Ditolak: '.$task->partner_note : 'Belum direspons sejak '.$task->created_at->diffForHumans() }} · trip {{ $task->starts_at->translatedFormat('j M') }}</p>
                        </div>
                        <a href="{{ route('orders.show', $task->order) }}" class="btn btn-secondary btn-sm min-h-11 sm:min-h-0">{{ $task->status === 'ditolak' ? 'Alihkan' : 'Lihat' }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-6 xl:col-span-2">
            <div class="flex items-center justify-between">
                <h3 class="font-display text-xl font-semibold text-slate-900">Pendapatan 6 bulan</h3>
                <span class="text-xs text-slate-400">pembayaran terverifikasi</span>
            </div>
            <div class="mt-4 h-64"><canvas data-chart="line" data-format="rupiah" data-values='@json($charts['revenue'])'></canvas></div>
        </div>
        <div class="card p-6">
            <h3 class="font-display text-xl font-semibold text-slate-900">Paket terlaris</h3>
            <div class="mt-4 h-64"><canvas data-chart="doughnut" data-values='@json($charts['packages'])'></canvas></div>
        </div>
    </div>

    <div class="card mt-6 p-6">
        <h3 class="font-display text-xl font-semibold text-slate-900">Pesanan masuk 30 hari terakhir</h3>
        <div class="mt-4 h-56"><canvas data-chart="bar" data-values='@json($charts['orders'])'></canvas></div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between p-6 pb-3">
                <h3 class="font-display text-xl font-semibold text-slate-900">Keberangkatan 7 hari ke depan</h3>
                <a href="{{ route('orders.index', ['status' => 'confirmed']) }}" class="text-sm font-semibold text-brand-700">Semua →</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($departures as $order)
                    <li class="flex items-center gap-4 px-6 py-3">
                        <div class="w-12 shrink-0 rounded-xl bg-brand-50 py-1.5 text-center text-brand-800">
                            <p class="text-[11px] font-bold uppercase">{{ $order->travel_date->translatedFormat('M') }}</p>
                            <p class="font-display text-lg leading-none font-semibold">{{ $order->travel_date->format('d') }}</p>
                        </div>
                        <div class="min-w-0 flex-1 text-sm">
                            <p class="truncate font-semibold text-slate-900">{{ $order->package->name }}</p>
                            <p class="text-xs text-slate-500">{{ $order->contact_name }} · {{ $order->pax }} org · {{ $order->pickup_point }}</p>
                        </div>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a>
                    </li>
                @empty
                    <li class="px-6 py-10 text-center text-sm text-slate-400">Tidak ada keberangkatan minggu ini.</li>
                @endforelse
            </ul>
        </div>

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between p-6 pb-3">
                <h3 class="font-display text-xl font-semibold text-slate-900">Bukti bayar terbaru</h3>
                <a href="{{ route('admin.payments.index') }}" class="text-sm font-semibold text-brand-700">Verifikasi →</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($latestPayments as $payment)
                    <li class="flex items-center gap-4 px-6 py-3">
                        <img src="{{ $payment->proofUrl() }}" alt="" class="size-11 rounded-lg bg-slate-100 object-cover">
                        <div class="min-w-0 flex-1 text-sm">
                            <p class="font-semibold text-slate-900">{{ $payment->order->user->name }} · {{ $payment->typeLabel() }}</p>
                            <p class="text-xs text-slate-500">{{ $payment->order->code }} · {{ $payment->created_at->diffForHumans() }}</p>
                        </div>
                        <p class="text-sm font-semibold">@rupiah($payment->amount)</p>
                    </li>
                @empty
                    <li class="px-6 py-10 text-center text-sm text-slate-400">Semua pembayaran sudah diverifikasi. 🎉</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
