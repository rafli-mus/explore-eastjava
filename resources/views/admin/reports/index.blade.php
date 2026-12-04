@extends('layouts.panel')

@section('title', 'Laporan Pendapatan')

@section('content')
    <div class="no-print">
        @include('partials.admin-head', ['title' => 'Laporan Pendapatan', 'subtitle' => 'Dari pembayaran yang sudah diverifikasi.'])
    </div>

    <form method="GET" class="no-print card mt-6 grid gap-3 p-4 md:grid-cols-[1fr_1fr_1.5fr_auto_auto_auto]">
        <input type="date" name="from" value="{{ request('from', $from->toDateString()) }}" class="input @error('from') input-error @enderror">
        <input type="date" name="to" value="{{ request('to', $to->toDateString()) }}" class="input @error('to') input-error @enderror">
        <select name="package_id" class="input">
            <option value="">Semua paket</option>
            @foreach ($packages as $p)
                <option value="{{ $p->id }}" @selected((string) request('package_id') === (string) $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Tampilkan</button>
        <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn btn-secondary">Export CSV</a>
        <button type="button" onclick="window.print()" class="btn btn-secondary">Cetak</button>
    </form>
    @error('to') <p class="error-text">{{ $message }}</p> @enderror

    <p class="mt-6 text-sm text-slate-500">Periode {{ $from->translatedFormat('j F Y') }} – {{ $to->translatedFormat('j F Y') }}</p>
    <div class="mt-3 grid gap-4 sm:grid-cols-3">
        @include('partials.stat', ['label' => 'Total pendapatan', 'value' => 'Rp '.number_format($summary['revenue'], 0, ',', '.'), 'tone' => 'brand', 'icon' => 'M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'])
        @include('partials.stat', ['label' => 'Transaksi', 'value' => $summary['transactions'], 'tone' => 'sky', 'icon' => 'M3 7h18v10H3zM3 10h18'])
        @include('partials.stat', ['label' => 'Pesanan', 'value' => $summary['orders'], 'tone' => 'violet', 'icon' => 'M8 3v4m8-4v4M4 9h16M5 5h14v15H5z'])
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
        <div class="card overflow-x-auto">
            <table class="table-base">
                <thead><tr><th>Tanggal</th><th>Pesanan</th><th>Paket</th><th>Jenis</th><th class="text-right">Nominal</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $p)
                        <tr>
                            <td class="whitespace-nowrap">{{ $p->verified_at->translatedFormat('j M Y') }}</td>
                            <td><a href="{{ route('orders.show', $p->order) }}" class="font-mono text-xs font-semibold hover:text-brand-700">{{ $p->order->code }}</a><br><span class="text-xs text-slate-500">{{ $p->order->contact_name }}</span></td>
                            <td class="max-w-56 truncate">{{ $p->order->package->name }}</td>
                            <td>{{ $p->typeLabel() }}</td>
                            <td class="text-right font-semibold whitespace-nowrap">@rupiah($p->amount)</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-400">Tidak ada pendapatan di periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card self-start p-6">
            <h3 class="font-display text-xl font-semibold text-slate-900">Per paket</h3>
            <ul class="mt-4 space-y-3">
                @forelse ($perPackage as $p)
                    @php($pct = $summary['revenue'] ? round($p->revenue / $summary['revenue'] * 100) : 0)
                    <li class="text-sm">
                        <div class="flex justify-between gap-3"><span class="truncate">{{ $p->name }}</span><span class="font-semibold whitespace-nowrap">@rupiah($p->revenue)</span></div>
                        <div class="mt-1 h-1.5 rounded-full bg-slate-100"><div class="h-full rounded-full bg-brand-500" style="width: {{ $pct }}%"></div></div>
                    </li>
                @empty
                    <li class="text-sm text-slate-400">-</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="no-print mt-6">{{ $payments->links() }}</div>
@endsection
