@extends('layouts.panel')

@section('title', 'Destinasi')

@section('content')
    @include('partials.admin-head', ['title' => 'Destinasi Wisata', 'subtitle' => 'Semua tempat wisata yang tampil di katalog.', 'create' => 'admin.destinations.create', 'createLabel' => '+ Destinasi'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 md:grid-cols-[2fr_1fr_1fr_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama atau kecamatan…" class="input">
        <select name="category_id" class="input">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected((string) request('category_id') === (string) $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="jenis" class="input">
            <option value="">Semua</option>
            <option value="tersembunyi" @selected(request('jenis') === 'tersembunyi')>Hidden gem</option>
            <option value="luar" @selected(request('jenis') === 'luar')>Add-on (luar Banyuwangi)</option>
            <option value="nonaktif" @selected(request('jenis') === 'nonaktif')>Nonaktif</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <div class="card mt-4 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Destinasi</th><th>Kategori</th><th>Lokasi</th><th class="text-right">Tiket</th><th>Paket</th><th>Status</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($destinations as $d)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <x-cover :src="$d->photoUrl()" alt="" :seed="$d->category->name" class="size-12 shrink-0 rounded-xl" />
                                <div>
                                    <a href="{{ route('destinasi.show', $d) }}" target="_blank" class="font-semibold text-slate-900 hover:text-brand-700">{{ $d->name }}</a>
                                    <div class="mt-0.5 flex gap-1">
                                        @if ($d->is_hidden_gem) <span class="chip bg-amber-50 py-0 text-[10px] text-amber-700">Hidden gem</span> @endif
                                        @if ($d->is_addon) <span class="chip bg-violet-50 py-0 text-[10px] text-violet-700">Add-on</span> @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $d->category->name }}</td>
                        <td class="text-xs">{{ $d->kecamatan }}, {{ $d->kabupaten }}</td>
                        <td class="text-right whitespace-nowrap">{{ $d->ticket_price ? 'Rp '.number_format($d->ticket_price, 0, ',', '.') : 'Gratis' }}</td>
                        <td>{{ $d->packages_count }}</td>
                        <td><x-status-badge :status="$d->is_active ? 'done' : 'cancelled'" :label="$d->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.destinations.edit', $d), 'delete' => route('admin.destinations.destroy', $d), 'confirm' => 'Hapus destinasi '.$d->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-slate-400">Tidak ada destinasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $destinations->links() }}</div>
@endsection
