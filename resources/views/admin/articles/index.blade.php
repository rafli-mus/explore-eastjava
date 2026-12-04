@extends('layouts.panel')

@section('title', 'Artikel')

@section('content')
    @include('partials.admin-head', ['title' => 'Artikel & Tips', 'subtitle' => 'Konten blog untuk halaman Artikel.', 'create' => 'admin.articles.create', 'createLabel' => '+ Artikel'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_180px_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul…" class="input">
        <select name="status" class="input">
            <option value="">Semua</option>
            <option value="terbit" @selected(request('status') === 'terbit')>Terbit / terjadwal</option>
            <option value="draf" @selected(request('status') === 'draf')>Draf</option>
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="card mt-4 overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Judul</th><th>Destinasi</th><th>Penulis</th><th>Terbit</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($articles as $a)
                    <tr>
                        <td class="max-w-md"><p class="truncate font-semibold text-slate-900">{{ $a->title }}</p><p class="truncate text-xs text-slate-500">{{ $a->excerpt }}</p></td>
                        <td class="text-xs">{{ $a->destination?->name ?? '-' }}</td>
                        <td>{{ $a->author->name }}</td>
                        <td class="whitespace-nowrap">
                            @if (! $a->published_at)
                                <span class="chip bg-slate-100 text-slate-600">Draf</span>
                            @elseif ($a->published_at->isFuture())
                                <span class="chip bg-amber-50 text-amber-700">Terjadwal {{ $a->published_at->translatedFormat('j M') }}</span>
                            @else
                                {{ $a->published_at->translatedFormat('j M Y') }}
                            @endif
                        </td>
                        <td>@include('partials.row-actions', ['edit' => route('admin.articles.edit', $a), 'delete' => route('admin.articles.destroy', $a), 'confirm' => 'Hapus artikel ini?'])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-slate-400">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $articles->links() }}</div>
@endsection
