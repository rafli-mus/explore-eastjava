@extends('layouts.panel')

@section('title', 'Layanan Tambahan')

@section('content')
    @include('partials.admin-head', ['title' => 'Layanan Tambahan (Add-on)', 'subtitle' => 'Jip & kuda Bromo, porter, dokumentasi, sewa alat, dan lainnya.', 'create' => 'admin.addons.create', 'createLabel' => '+ Add-on'])

    <div class="card mt-6 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Nama</th><th>Destinasi terkait</th><th class="text-right">Harga</th><th>Dipesan</th><th>Status</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($addons as $addon)
                    <tr>
                        <td><p class="font-semibold text-slate-900">{{ $addon->name }}</p><p class="max-w-md truncate text-xs text-slate-500">{{ $addon->description }}</p></td>
                        <td>{{ $addon->destination?->name ?? '-' }}</td>
                        <td class="text-right whitespace-nowrap font-semibold">@rupiah($addon->price) <span class="text-xs font-normal text-slate-400">/{{ $addon->unit }}</span></td>
                        <td>{{ $addon->orders_count }}×</td>
                        <td><x-status-badge :status="$addon->is_active ? 'done' : 'cancelled'" :label="$addon->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.addons.edit', $addon), 'delete' => route('admin.addons.destroy', $addon), 'confirm' => 'Hapus add-on '.$addon->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-slate-400">Belum ada add-on.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $addons->links() }}</div>
@endsection
