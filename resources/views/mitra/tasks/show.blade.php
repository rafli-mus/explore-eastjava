@extends('layouts.panel')

@section('title', 'Tugas '.$task->order->code)

@section('content')
    <a href="{{ route('mitra.dashboard') }}" class="text-sm font-semibold text-brand-700">← Kembali</a>

    <div class="mt-3 grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="card p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display text-xl font-semibold text-slate-900">{{ $task->order->package->name }}</h2>
                <x-status-badge :status="$task->status" :label="$task->statusLabel()" />
            </div>

            {{-- Isi pesan tugas, sama persis dengan yang dikirim lewat email. --}}
            <div class="mt-4 space-y-1.5 rounded-2xl bg-slate-50 p-4 text-sm leading-relaxed text-slate-700 ring-1 ring-slate-100">
                @foreach (explode("\n", $task->message) as $baris)
                    <p class="{{ $loop->first ? 'font-semibold text-slate-900' : '' }}">{{ $baris }}</p>
                @endforeach
            </div>

            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-slate-500">Mulai</dt>
                    <dd class="font-semibold text-slate-900">{{ $task->starts_at->translatedFormat('l, j F Y · H.i') }}</dd>
                </div>
                @if ($task->ends_at)
                    <div>
                        <dt class="text-slate-500">Check-out</dt>
                        <dd class="font-semibold text-slate-900">{{ $task->ends_at->translatedFormat('l, j F Y · H.i') }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-slate-500">Kontak rombongan</dt>
                    <dd class="font-semibold text-slate-900">{{ $task->contact_name }} · <a href="tel:{{ $task->contact_phone }}" class="text-brand-700">{{ $task->contact_phone }}</a></dd>
                </div>
                @if ($task->location)
                    <div>
                        <dt class="text-slate-500">Lokasi</dt>
                        <dd class="font-semibold text-slate-900">{{ $task->location }}</dd>
                    </div>
                @endif
            </dl>

            @if ($task->partner_note)
                <p class="mt-5 rounded-xl bg-sky-50 p-3 text-sm text-sky-900"><span class="font-semibold">Catatan Anda:</span> {{ $task->partner_note }}</p>
            @endif
        </div>

        <div class="space-y-4">
            @can('respond', $task)
                <form method="POST" action="{{ route('mitra.tasks.accept', $task) }}" class="card p-5">
                    @csrf @method('PATCH')
                    <h3 class="font-semibold text-slate-900">Terima tugas</h3>
                    <label for="catatan-terima" class="label mt-3">{{ $task->role === 'kendaraan' ? 'Nama sopir & plat nomor' : ($task->role === 'guide' ? 'Nama guide yang bertugas' : 'Catatan untuk tamu') }} <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="catatan-terima" name="partner_note" maxlength="255" class="input" placeholder="{{ $task->role === 'kendaraan' ? 'Pak Slamet · P 1234 AB' : '' }}">
                    <button class="btn btn-primary mt-4 min-h-11 w-full">Terima tugas</button>
                </form>

                <form method="POST" action="{{ route('mitra.tasks.reject', $task) }}" class="card p-5">
                    @csrf @method('PATCH')
                    <h3 class="font-semibold text-slate-900">Tidak bisa menjalankan?</h3>
                    <label for="alasan" class="label mt-3">Alasan penolakan</label>
                    <input id="alasan" name="partner_note" maxlength="255" required class="input @error('partner_note') input-error @enderror" value="{{ old('partner_note') }}">
                    @error('partner_note') <p class="error-text">{{ $message }}</p> @enderror
                    <button class="btn btn-danger mt-4 min-h-11 w-full">Tolak tugas</button>
                </form>
            @endcan

            @can('complete', $task)
                <form method="POST" action="{{ route('mitra.tasks.complete', $task) }}" class="card p-5">
                    @csrf @method('PATCH')
                    <p class="text-sm text-slate-600">Sudah menjalankan tugas ini?</p>
                    <button class="btn btn-primary mt-3 min-h-11 w-full">Tandai selesai</button>
                </form>
            @endcan

            @if ($task->status === 'diterima' && $task->starts_at->isFuture())
                <p class="card p-5 text-sm text-slate-600">Tugas sudah Anda terima. Tombol "Tandai selesai" muncul setelah waktu tugas tiba.</p>
            @endif
        </div>
    </div>
@endsection
