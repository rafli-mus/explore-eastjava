@extends('layouts.panel')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    <h2 class="page-title">Verifikasi Pembayaran</h2>
    <p class="text-slate-500">Cek bukti transfer, lalu verifikasi atau tolak. Pembayaran pertama yang diverifikasi akan mengonfirmasi pesanan.</p>

    {{-- Tab status --}}
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach (['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $value => $label)
            <a href="{{ route('admin.payments.index', array_merge(request()->except('page'), ['status' => $value])) }}"
               class="rounded-full px-4 py-1.5 text-sm font-semibold {{ $status === $value ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <form method="GET" class="card mt-4 grid gap-3 p-4 sm:grid-cols-[1fr_200px_auto]">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan / nama wisatawan" class="input">
        <select name="type" class="input">
            <option value="">Semua jenis</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="card mt-4 overflow-hidden">
        @if ($payments->isEmpty())
            <p class="p-12 text-center text-slate-500">Tidak ada pembayaran.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr><th>Bukti</th><th>Pesanan</th><th>Jenis</th><th class="text-right">Nominal</th><th>Status</th><th class="text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($payments as $p)
                            <tr class="hover:bg-slate-50">
                                <td>
                                    <a href="{{ $p->proofUrl() }}" target="_blank" title="Lihat ukuran penuh">
                                        <img src="{{ $p->proofUrl() }}" alt="Bukti" class="size-14 rounded-lg border border-slate-200 object-cover">
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('orders.show', $p->order) }}" class="font-mono text-xs font-semibold text-slate-900 hover:text-brand-700 hover:underline">{{ $p->order->code }}</a><br>
                                    <span class="text-xs text-slate-500">{{ $p->order->user->name }} · {{ $p->order->package->name }}</span><br>
                                    <span class="text-xs text-slate-400">Dikirim {{ $p->created_at->diffForHumans() }}</span>
                                </td>
                                <td>{{ $p->typeLabel() }}</td>
                                <td class="text-right font-semibold whitespace-nowrap">@rupiah($p->amount)<br><span class="text-xs font-normal text-slate-400">dari @rupiah($p->order->total_price)</span></td>
                                <td>
                                    <x-status-badge :status="$p->status" :label="$p->statusLabel()" />
                                    @if ($p->admin_note)<p class="mt-1 max-w-48 text-xs text-slate-500">{{ $p->admin_note }}</p>@endif
                                </td>
                                <td class="text-right">
                                    @if ($p->status === 'pending')
                                        @include('admin.payments._actions', ['payment' => $p])
                                    @else
                                        <span class="text-xs text-slate-400">oleh {{ $p->verifier?->name ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $payments->links() }}</div>
@endsection
