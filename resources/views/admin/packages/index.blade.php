@extends('layouts.panel')

@section('title', 'Paket Wisata')

@section('content')
    @include('partials.admin-head', ['title' => 'Paket Wisata', 'subtitle' => 'Gabungan destinasi per hari + penginapan + harga per orang.', 'create' => 'admin.packages.create', 'createLabel' => '+ Paket'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_200px_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama paket…" class="input">
        <select name="durasi" class="input">
            <option value="">Semua durasi</option>
            @for ($i = 1; $i <= 7; $i++)
                <option value="{{ $i }}" @selected((string) request('durasi') === (string) $i)>{{ $i }} hari</option>
            @endfor
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="card mt-4 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Paket</th><th>Durasi</th><th>Penginapan</th><th>Destinasi</th><th class="text-right">Harga/orang</th><th>Pesanan</th><th>Status</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($packages as $p)
                    <tr>
                        <td><a href="{{ route('paket.show', $p) }}" target="_blank" class="font-semibold text-slate-900 hover:text-brand-700">{{ $p->name }}</a> @if ($p->is_featured)<span class="chip bg-amber-50 py-0 text-[10px] text-amber-700">Favorit</span>@endif</td>
                        <td class="whitespace-nowrap">{{ $p->duration_days }}H{{ $p->duration_nights }}M</td>
                        <td class="text-xs">{{ $p->accommodation?->name ?? '-' }}</td>
                        <td>{{ $p->destinations_count }}</td>
                        <td class="text-right font-semibold whitespace-nowrap">@rupiah($p->price)</td>
                        <td>{{ $p->orders_count }}</td>
                        <td><x-status-badge :status="$p->is_active ? 'done' : 'cancelled'" :label="$p->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.packages.edit', $p), 'delete' => route('admin.packages.destroy', $p), 'confirm' => 'Hapus paket '.$p->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-slate-400">Belum ada paket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $packages->links() }}</div>
@endsection
