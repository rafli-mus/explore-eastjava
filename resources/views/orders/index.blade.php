@extends('layouts.panel')

@php($isAdmin = auth()->user()->isAdmin())
@section('title', $isAdmin ? 'Semua Pesanan' : 'Pesanan Saya')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="page-title">{{ $isAdmin ? 'Semua Pesanan' : 'Pesanan Saya' }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $isAdmin ? 'Pantau seluruh transaksi paket wisata.' : 'Riwayat dan status perjalananmu.' }}</p>
        </div>
        @unless ($isAdmin)
            <a href="{{ route('paket.index') }}" class="btn btn-primary">+ Pesan paket</a>
        @endunless
    </div>

    <form method="GET" class="card mt-6 grid gap-3 p-4 md:grid-cols-3 xl:grid-cols-[2fr_1fr_1.4fr_1fr_1fr_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Kode, nama pemesan, paket…" class="input">
        <select name="status" class="input">
            <option value="">Semua status</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="package_id" class="input">
            <option value="">Semua paket</option>
            @foreach ($packages as $p)
                <option value="{{ $p->id }}" @selected((string) request('package_id') === (string) $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="input" title="Berangkat dari">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="input" title="Berangkat sampai">
        <div class="flex gap-2">
            <button class="btn btn-primary flex-1">Filter</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary" title="Reset">✕</a>
        </div>
    </form>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Paket</th>
                        @if ($isAdmin) <th>Pemesan</th> @endif
                        <th>Berangkat</th>
                        <th>Peserta</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-slate-50/60">
                            <td class="font-mono text-xs font-semibold text-slate-900">{{ $order->code }}</td>
                            <td class="max-w-64"><p class="truncate font-medium text-slate-900">{{ $order->package->name }}</p><p class="text-xs text-slate-400">{{ $order->package->durationLabel() }}</p></td>
                            @if ($isAdmin)
                                <td><p class="font-medium">{{ $order->contact_name }}</p><p class="text-xs text-slate-400">{{ $order->user->email }}</p></td>
                            @endif
                            <td class="whitespace-nowrap">{{ $order->travel_date->translatedFormat('j M Y') }}</td>
                            <td>{{ $order->pax }} org</td>
                            <td class="whitespace-nowrap font-semibold">@rupiah($order->total_price)</td>
                            <td><x-status-badge :status="$order->status" :label="$order->statusLabel()" /></td>
                            <td class="text-right"><a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-12 text-center text-slate-500">Belum ada pesanan.
                            @unless ($isAdmin) <a href="{{ route('paket.index') }}" class="font-semibold text-brand-700">Pilih paket pertamamu →</a> @endunless
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
