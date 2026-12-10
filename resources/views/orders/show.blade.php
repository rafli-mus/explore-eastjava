@extends('layouts.panel')

@section('title', 'Pesanan '.$order->code)

@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $paid = $order->paidAmount();
        $percent = $order->total_price ? min(100, round($paid / $order->total_price * 100)) : 0;
    @endphp

    {{-- Header --}}
    <div class="card overflow-hidden">
        <div class="grid md:grid-cols-[260px_1fr]">
            <x-cover :src="$order->package->coverUrl()" :alt="$order->package->name" class="h-44 md:h-full" />
            <div class="p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-mono text-xs font-semibold text-slate-400">{{ $order->code }}</p>
                        <h2 class="mt-1 font-display text-3xl font-semibold text-slate-900">{{ $order->package->name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $order->travel_date->translatedFormat('l, j F Y') }}
                            @if ($order->package->duration_days > 1) – {{ $order->endDate()->translatedFormat('j F Y') }} @endif
                            · {{ $order->pax }} orang
                        </p>
                    </div>
                    <x-status-badge :status="$order->status" :label="$order->statusLabel()" class="text-sm" />
                </div>

                <div class="mt-6">
                    <div class="flex justify-between text-xs text-slate-500"><span>Terbayar (terverifikasi) @rupiah($paid)</span><span>Total @rupiah($order->total_price)</span></div>
                    <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-sun" style="width: {{ $percent }}%"></div></div>
                </div>

                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn btn-secondary btn-sm">Cetak e-voucher</a>
                    <a href="{{ route('paket.show', $order->package) }}" class="btn btn-secondary btn-sm">Lihat paket</a>
                    @can('cancel', $order)
                        <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Batalkan pesanan ini?">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm border border-rose-200 text-rose-600 hover:bg-rose-50">Batalkan pesanan</button>
                        </form>
                    @endcan
                    @if ($isAdmin)
                        @if ($order->status === 'confirmed' && $order->isFullyPaid())
                            <form method="POST" action="{{ route('admin.orders.complete', $order) }}" data-confirm="Tandai trip ini selesai?">
                                @csrf @method('PATCH')
                                <button class="btn btn-primary btn-sm">Tandai selesai</button>
                            </form>
                        @endif
                        @if (! in_array($order->status, ['done', 'cancelled'], true))
                            <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" data-confirm="Batalkan pesanan sebagai admin?">
                                @csrf @method('PATCH')
                                <button class="btn btn-danger btn-sm">Batalkan (admin)</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_400px]">
        <div class="space-y-6">
            {{-- Rincian biaya --}}
            <div class="card p-6">
                <h3 class="font-display text-xl font-semibold text-slate-900">Rincian biaya</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ $order->package->name }} — @rupiah($order->price_per_pax) × {{ $order->pax }}</dt><dd class="font-semibold">@rupiah($order->price_per_pax * $order->pax)</dd></div>
                    @foreach ($order->addons as $addon)
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ $addon->name }} — @rupiah($addon->pivot->price) × {{ $addon->pivot->quantity }}</dt><dd class="font-semibold">@rupiah($addon->pivot->subtotal)</dd></div>
                    @endforeach
                    <div class="flex justify-between gap-3 border-t border-dashed border-slate-200 pt-3 text-base"><dt class="font-semibold">Total</dt><dd class="font-display text-2xl font-semibold text-brand-700">@rupiah($order->total_price)</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Sisa yang harus dibayar</dt><dd class="font-semibold text-rose-600">@rupiah($order->remainingAmount())</dd></div>
                </dl>
            </div>

            {{-- Detail trip --}}
            <div class="card p-6">
                <h3 class="font-display text-xl font-semibold text-slate-900">Detail trip</h3>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-400">Pemesan</dt><dd class="font-semibold">{{ $order->contact_name }} · {{ $order->contact_phone }}</dd></div>
                    <div><dt class="text-slate-400">Titik jemput</dt><dd class="font-semibold">{{ $order->pickup_point }}</dd></div>
                    <div><dt class="text-slate-400">Penginapan</dt><dd class="font-semibold">{{ $order->package->accommodation?->name ?? 'Tanpa menginap' }}</dd></div>
                    <div><dt class="text-slate-400">Dipesan</dt><dd class="font-semibold">{{ $order->created_at->translatedFormat('j F Y, H:i') }}</dd></div>
                    @if ($order->notes)
                        <div class="sm:col-span-2"><dt class="text-slate-400">Catatan</dt><dd>{{ $order->notes }}</dd></div>
                    @endif
                </dl>
                <h4 class="mt-6 text-sm font-semibold text-slate-900">Destinasi</h4>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($order->package->destinations as $destination)
                        <a href="{{ route('destinasi.show', $destination) }}" class="chip bg-brand-50 text-brand-800 hover:bg-brand-100">H{{ $destination->pivot->day }} · {{ $destination->name }}</a>
                    @endforeach
                </div>
            </div>

            {{-- Tugas mitra (admin) / Tim perjalanan (client) --}}
            @if ($isAdmin)
                @include('orders.partials.tugas-mitra-admin')
            @else
                @include('orders.partials.tim-perjalanan')
            @endif

            {{-- Ulasan --}}
            @if ($order->review)
                <div class="card p-6">
                    <h3 class="font-display text-xl font-semibold text-slate-900">Ulasan</h3>
                    <div class="mt-3">@include('partials.stars', ['rating' => $order->review->rating])</div>
                    <p class="mt-2 text-slate-600">{{ $order->review->comment }}</p>
                </div>
            @elseif (auth()->user()->can('review', $order))
                <form id="ulasan" method="POST" action="{{ route('reviews.store', $order) }}" class="card p-6">
                    @csrf
                    <h3 class="font-display text-xl font-semibold text-slate-900">Bagaimana perjalananmu?</h3>
                    <div class="mt-4 flex items-center gap-3">
                        <div data-star-input class="flex gap-1 text-3xl">
                            @for ($i = 1; $i <= 5; $i++)
                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="sr-only" @checked(old('rating') == $i)>
                                <label for="star{{ $i }}" class="cursor-pointer text-slate-300 transition">★</label>
                            @endfor
                        </div>
                        <span data-star-text class="text-sm text-slate-500"></span>
                    </div>
                    @error('rating') <p class="error-text">{{ $message }}</p> @enderror
                    <textarea name="comment" rows="3" placeholder="Ceritakan pengalamanmu…" class="input mt-4 @error('comment') input-error @enderror">{{ old('comment') }}</textarea>
                    @error('comment') <p class="error-text">{{ $message }}</p> @enderror
                    <button class="btn btn-primary mt-4">Kirim ulasan</button>
                </form>
            @endif
        </div>

        {{-- Pembayaran --}}
        <div class="space-y-6">
            @can('pay', $order)
                <form method="POST" action="{{ route('payments.store', $order) }}" enctype="multipart/form-data" class="card p-6">
                    @csrf
                    <h3 class="font-display text-xl font-semibold text-slate-900">Upload bukti transfer</h3>
                    <div class="mt-3 rounded-2xl bg-brand-50 p-4 text-sm text-brand-900">
                        <p>Transfer ke <strong>{{ config('wisata.bank.name') }} {{ config('wisata.bank.number') }}</strong></p>
                        <p>a.n. {{ config('wisata.bank.holder') }}</p>
                    </div>
                    <div class="mt-4 space-y-2">
                        @if ($paid > 0)
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-brand-500 bg-brand-50/60 p-3 text-sm">
                                <span><input type="radio" name="type" value="pelunasan" checked class="mr-2 accent-brand-600">Pelunasan</span>
                                <strong>@rupiah($order->remainingAmount())</strong>
                            </label>
                        @else
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3 text-sm has-checked:border-brand-500 has-checked:bg-brand-50/60">
                                <span><input type="radio" name="type" value="dp" @checked(old('type', 'dp') === 'dp') class="mr-2 accent-brand-600">DP {{ config('wisata.dp_percent') }}%</span>
                                <strong>@rupiah($order->minimumDp())</strong>
                            </label>
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3 text-sm has-checked:border-brand-500 has-checked:bg-brand-50/60">
                                <span><input type="radio" name="type" value="lunas" @checked(old('type') === 'lunas') class="mr-2 accent-brand-600">Bayar lunas</span>
                                <strong>@rupiah($order->total_price)</strong>
                            </label>
                        @endif
                    </div>
                    @error('type') <p class="error-text">{{ $message }}</p> @enderror
                    <label class="mt-4 block">
                        <span class="label">Foto bukti transfer (JPG/PNG, maks 2 MB)</span>
                        <input type="file" name="proof_photo" accept="image/*" data-preview="#proof-preview" class="input file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1 file:text-brand-700 @error('proof_photo') input-error @enderror">
                    </label>
                    <img id="proof-preview" class="mt-3 hidden max-h-48 rounded-xl" alt="Preview bukti">
                    @error('proof_photo') <p class="error-text">{{ $message }}</p> @enderror
                    <button class="btn btn-primary mt-4 w-full">Kirim bukti pembayaran</button>
                </form>
            @elseif ($order->hasPendingPayment())
                <div class="card border-amber-200! bg-amber-50 p-5 text-sm text-amber-900">Bukti pembayaran sedang diverifikasi admin.</div>
            @endif

            <div class="card p-6">
                <h3 class="font-display text-xl font-semibold text-slate-900">Riwayat pembayaran</h3>
                <ul class="mt-4 space-y-3">
                    @forelse ($order->payments->sortByDesc('created_at') as $payment)
                        <li class="flex items-center gap-3 rounded-2xl border border-slate-100 p-3">
                            <a href="{{ $payment->proofUrl() }}" target="_blank"><img src="{{ $payment->proofUrl() }}" alt="Bukti" class="size-12 rounded-lg bg-slate-100 object-cover"></a>
                            <div class="min-w-0 flex-1 text-sm">
                                <p class="font-semibold">{{ $payment->typeLabel() }} · @rupiah($payment->amount)</p>
                                <p class="text-xs text-slate-400">{{ $payment->created_at->translatedFormat('j M Y, H:i') }}</p>
                                @if ($payment->admin_note) <p class="text-xs text-rose-600">{{ $payment->admin_note }}</p> @endif
                            </div>
                            <x-status-badge :status="$payment->status" :label="$payment->statusLabel()" />
                        </li>
                    @empty
                        <li class="text-sm text-slate-400">Belum ada pembayaran.</li>
                    @endforelse
                </ul>
                @if ($isAdmin && $order->hasPendingPayment())
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-sun btn-sm mt-4 w-full">Verifikasi pembayaran</a>
                @endif
            </div>
        </div>
    </div>
@endsection
