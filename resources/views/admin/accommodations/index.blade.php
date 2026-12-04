@extends('layouts.panel')

@section('title', 'Penginapan')

@section('content')
    @include('partials.admin-head', ['title' => 'Penginapan', 'subtitle' => 'Hotel, homestay, dan resort mitra yang dipakai paket.', 'create' => 'admin.accommodations.create', 'createLabel' => '+ Penginapan'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_200px_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama atau kecamatan…" class="input">
        <select name="type" class="input">
            <option value="">Semua tipe</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="card mt-4 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Penginapan</th><th>Tipe</th><th>Lokasi</th><th class="text-right">Per malam</th><th>Paket</th><th>Status</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($accommodations as $a)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $a->name }} @if ($a->stars)<span class="text-xs text-amber-500">{{ str_repeat('★', $a->stars) }}</span>@endif</td>
                        <td>{{ $a->typeLabel() }}</td>
                        <td class="text-xs">{{ $a->kecamatan }}, {{ $a->kabupaten }}</td>
                        <td class="text-right font-semibold whitespace-nowrap">@rupiah($a->price_per_night)</td>
                        <td>{{ $a->packages_count }}</td>
                        <td><x-status-badge :status="$a->is_active ? 'done' : 'cancelled'" :label="$a->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.accommodations.edit', $a), 'delete' => route('admin.accommodations.destroy', $a), 'confirm' => 'Hapus '.$a->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-slate-400">Tidak ada penginapan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $accommodations->links() }}</div>
@endsection
