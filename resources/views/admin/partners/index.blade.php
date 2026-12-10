@extends('layouts.panel')

@section('title', 'Mitra')

@section('content')
    @include('partials.admin-head', ['title' => 'Mitra', 'subtitle' => 'Penyedia kendaraan, guide, dan penginapan yang menjalankan paket. Mereka menerima tugas otomatis.', 'create' => 'admin.partners.create', 'createLabel' => '+ Mitra'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_200px_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama atau kabupaten…" class="input">
        <select name="type" class="input">
            <option value="">Semua jenis</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    {{-- HP: kartu --}}
    <div class="mt-4 space-y-3 md:hidden">
        @forelse ($partners as $p)
            <div class="card p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-900">{{ $p->name }}</p>
                        <p class="text-sm text-slate-500">{{ $p->typeLabel() }} · {{ $p->kabupaten }}</p>
                        <p class="text-sm text-slate-500">{{ $p->user->email }} · {{ $p->phone }}</p>
                    </div>
                    <x-status-badge :status="$p->is_active ? 'done' : 'cancelled'" :label="$p->is_active ? 'Aktif' : 'Nonaktif'" />
                </div>
                <div class="mt-3 flex items-center justify-between text-sm">
                    <span class="text-slate-500">{{ $p->tugas_aktif }} tugas aktif</span>
                    @include('partials.row-actions', ['edit' => route('admin.partners.edit', $p), 'delete' => route('admin.partners.destroy', $p), 'confirm' => 'Hapus mitra '.$p->name.'?'])
                </div>
            </div>
        @empty
            <p class="card p-8 text-center text-sm text-slate-400">Belum ada mitra.</p>
        @endforelse
    </div>

    {{-- Desktop: tabel --}}
    <div class="card mt-4 hidden overflow-x-auto md:block">
        <table class="table-base">
            <thead><tr><th>Mitra</th><th>Jenis</th><th>Kontak</th><th>Akun login</th><th>Tugas aktif</th><th>Status</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($partners as $p)
                    <tr>
                        <td>
                            <p class="font-semibold text-slate-900">{{ $p->name }}</p>
                            <p class="text-xs text-slate-500">{{ $p->accommodation?->name ?? $p->vehicle_info ?? $p->languages }} · {{ $p->kabupaten }}</p>
                        </td>
                        <td>{{ $p->typeLabel() }}</td>
                        <td class="text-sm whitespace-nowrap">{{ $p->phone }}</td>
                        <td class="text-sm">{{ $p->user->email }}</td>
                        <td>{{ $p->tugas_aktif }}</td>
                        <td><x-status-badge :status="$p->is_active ? 'done' : 'cancelled'" :label="$p->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.partners.edit', $p), 'delete' => route('admin.partners.destroy', $p), 'confirm' => 'Hapus mitra '.$p->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-slate-400">Belum ada mitra.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $partners->links() }}</div>
@endsection
