@extends('layouts.panel')

@section('title', 'Pengguna')

@section('content')
    @include('partials.admin-head', ['title' => 'Pengguna', 'subtitle' => 'Akun admin dan wisatawan.', 'create' => 'admin.users.create', 'createLabel' => '+ Pengguna'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_200px_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama, email, atau no. HP…" class="input">
        <select name="role" class="input">
            <option value="">Semua role</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="wisatawan" @selected(request('role') === 'wisatawan')>Wisatawan</option>
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="card mt-4 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Pengguna</th><th>No. HP</th><th>Role</th><th>Pesanan</th><th class="text-right">Total belanja</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $u)
                    <tr>
                        <td><div class="flex items-center gap-3">@include('partials.avatar', ['user' => $u])<div><p class="font-semibold text-slate-900">{{ $u->name }}</p><p class="text-xs text-slate-500">{{ $u->email }}</p></div></div></td>
                        <td>{{ $u->phone ?? '-' }}</td>
                        <td><span class="chip {{ $u->isAdmin() ? 'bg-brand-100 text-brand-800' : ($u->isMitra() ? 'bg-violet-100 text-violet-800' : 'bg-sky-100 text-sky-800') }}">{{ $u->isAdmin() ? 'Admin' : ($u->isMitra() ? 'Mitra' : 'Wisatawan') }}</span></td>
                        <td>{{ $u->orders_count }}</td>
                        <td class="text-right font-semibold">@rupiah($u->total_spent ?? 0)</td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.users.edit', $u), 'delete' => route('admin.users.destroy', $u), 'confirm' => 'Hapus akun '.$u->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-slate-400">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection
