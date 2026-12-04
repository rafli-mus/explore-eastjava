@extends('layouts.panel')

@section('title', 'Pesan Masuk')

@section('content')
    @include('partials.admin-head', ['title' => 'Pesan Masuk', 'subtitle' => 'Dari form kontak: pertanyaan, trip custom, sewa mobil.'])

    <form method="GET" class="card mt-6 grid gap-3 p-4 md:grid-cols-[2fr_1fr_1fr_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama, no. HP, isi pesan…" class="input">
        <select name="subject" class="input">
            <option value="">Semua keperluan</option>
            @foreach ($subjects as $value => $label)
                <option value="{{ $value }}" @selected(request('subject') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="status" class="input">
            <option value="">Semua</option>
            <option value="belum" @selected(request('status') === 'belum')>Belum ditindaklanjuti</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <div class="mt-4 space-y-3">
        @forelse ($messages as $m)
            <div @class(['card p-5', 'border-l-4 border-l-sun' => ! $m->read_at])>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $m->name }} <span class="chip ml-1 bg-brand-50 text-brand-700">{{ $m->subjectLabel() }}</span></p>
                        <p class="text-xs text-slate-500">{{ $m->phone }} @if ($m->email) · {{ $m->email }} @endif · {{ $m->created_at->diffForHumans() }}</p>
                        @if ($m->vehicle)
                            <p class="mt-1 text-xs font-semibold text-amber-700">Sewa {{ $m->vehicle->name }} · {{ $m->date_needed?->translatedFormat('j F Y') }}</p>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $m->phone)) }}" target="_blank" rel="noopener" class="btn btn-sm bg-[#25D366] text-white">Balas WA</a>
                        <form method="POST" action="{{ route('admin.messages.read', $m) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-secondary btn-sm">{{ $m->read_at ? 'Tandai belum' : 'Selesai' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="Hapus pesan ini?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm border border-rose-200 text-rose-600 hover:bg-rose-50">Hapus</button>
                        </form>
                    </div>
                </div>
                <p class="mt-3 text-sm whitespace-pre-line text-slate-600">{{ $m->body }}</p>
            </div>
        @empty
            <div class="card p-10 text-center text-slate-400">Tidak ada pesan.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $messages->links() }}</div>
@endsection
