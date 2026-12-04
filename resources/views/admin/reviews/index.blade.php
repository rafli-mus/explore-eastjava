@extends('layouts.panel')

@section('title', 'Ulasan')

@section('content')
    @include('partials.admin-head', ['title' => 'Ulasan Wisatawan', 'subtitle' => 'Rata-rata rating: '.number_format((float) $average, 1, ',', '').' dari 5'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 md:grid-cols-[2fr_1.5fr_1fr_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari komentar atau nama…" class="input">
        <select name="package_id" class="input">
            <option value="">Semua paket</option>
            @foreach ($packages as $p)
                <option value="{{ $p->id }}" @selected((string) request('package_id') === (string) $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <select name="rating" class="input">
            <option value="">Semua rating</option>
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" @selected((string) request('rating') === (string) $i)>{{ $i }} ★</option>
            @endfor
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <div class="mt-4 grid gap-4 md:grid-cols-2">
        @forelse ($reviews as $review)
            <div class="card p-5">
                <div class="flex items-center gap-3">
                    @include('partials.avatar', ['user' => $review->user])
                    <div class="min-w-0 flex-1 text-sm">
                        <p class="font-semibold text-slate-900">{{ $review->user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $review->package->name }} · {{ $review->created_at->translatedFormat('j M Y') }}</p>
                    </div>
                    @include('partials.stars', ['rating' => $review->rating, 'size' => 'size-3.5'])
                </div>
                <p class="mt-3 text-sm text-slate-600">{{ $review->comment ?: '(tanpa komentar)' }}</p>
                <div class="mt-3 flex justify-between text-xs">
                    <a href="{{ route('orders.show', $review->order) }}" class="font-mono text-slate-400 hover:text-brand-700">{{ $review->order->code }}</a>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Hapus ulasan ini?">
                        @csrf @method('DELETE')
                        <button class="text-rose-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card col-span-full p-10 text-center text-slate-400">Belum ada ulasan.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $reviews->links() }}</div>
@endsection
