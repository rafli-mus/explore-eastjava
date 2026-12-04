@extends('layouts.panel')

@section('title', 'Armada Sewa')

@section('content')
    @include('partials.admin-head', ['title' => 'Armada Sewa Mobil', 'subtitle' => 'Mobil + driver yang tampil di halaman Sewa Mobil.', 'create' => 'admin.vehicles.create', 'createLabel' => '+ Armada'])

    <div class="card mt-6 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Armada</th><th>Tipe</th><th>Kapasitas</th><th class="text-right">Harga/hari</th><th>Permintaan</th><th>Status</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($vehicles as $v)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $v->name }}</td>
                        <td>{{ $v->typeLabel() }}</td>
                        <td>{{ $v->capacity }} org</td>
                        <td class="text-right font-semibold whitespace-nowrap">@rupiah($v->price_per_day)</td>
                        <td>{{ $v->messages_count }}</td>
                        <td><x-status-badge :status="$v->is_active ? 'done' : 'cancelled'" :label="$v->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.vehicles.edit', $v), 'delete' => route('admin.vehicles.destroy', $v), 'confirm' => 'Hapus '.$v->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-slate-400">Belum ada armada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $vehicles->links() }}</div>
@endsection
