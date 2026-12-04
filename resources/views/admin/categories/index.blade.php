@extends('layouts.panel')

@section('title', 'Kategori Destinasi')

@section('content')
    @include('partials.admin-head', ['title' => 'Kategori Destinasi', 'subtitle' => 'Pengelompokan destinasi: pantai, air terjun, budaya, dll.', 'create' => 'admin.categories.create', 'createLabel' => '+ Kategori'])

    <form method="GET" class="card mt-6 flex gap-3 p-4">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kategori…" class="input">
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="card mt-4 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Nama</th><th>Deskripsi</th><th>Destinasi</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($categories as $category)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $category->name }}</td>
                        <td class="max-w-md text-slate-500">{{ $category->description ?? '-' }}</td>
                        <td><a href="{{ route('admin.destinations.index', ['category_id' => $category->id]) }}" class="chip bg-brand-50 text-brand-700">{{ $category->destinations_count }} destinasi</a></td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.categories.edit', $category), 'delete' => route('admin.categories.destroy', $category), 'confirm' => 'Hapus kategori '.$category->name.'?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 text-center text-slate-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $categories->links() }}</div>
@endsection
