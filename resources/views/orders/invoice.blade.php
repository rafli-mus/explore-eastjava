<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Voucher {{ $order->code }} · {{ config('wisata.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|outfit:500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 py-8 font-sans text-slate-800 antialiased print:py-0">
@php($paid = $order->payments->sum('amount'))
<div class="mx-auto max-w-3xl">
    <div class="no-print mb-4 flex justify-between">
        <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">← Kembali</a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
    </div>

    <div class="card overflow-hidden rounded-3xl">
        <div class="bg-ocean flex items-start justify-between gap-6 p-8 text-white">
            <div>
                @include('partials.brand', ['light' => true, 'size' => 'h-9'])
                <p class="mt-3 text-xs text-white/60">{{ config('wisata.address') }} · {{ config('wisata.phone') }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs tracking-widest text-white/60 uppercase">E-Voucher</p>
                <p class="font-mono text-lg font-semibold">{{ $order->code }}</p>
                <p class="text-xs text-sun">{{ $order->statusLabel() }}</p>
            </div>
        </div>

        <div class="grid gap-6 p-8 sm:grid-cols-2">
            <div>
                <p class="text-xs text-slate-400">Pemesan</p>
                <p class="font-semibold">{{ $order->contact_name }}</p>
                <p class="text-sm text-slate-500">{{ $order->contact_phone }} · {{ $order->user->email }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-xs text-slate-400">Jadwal</p>
                <p class="font-semibold">{{ $order->travel_date->translatedFormat('l, j F Y') }}</p>
                <p class="text-sm text-slate-500">{{ $order->package->durationLabel() }} · jemput di {{ $order->pickup_point }}</p>
            </div>
        </div>

        <div class="px-8">
            <h1 class="font-display text-2xl font-semibold">{{ $order->package->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">Penginapan: {{ $order->package->accommodation?->name ?? 'Tanpa menginap' }}</p>
            <p class="mt-1 text-sm text-slate-500">Destinasi: {{ $order->package->destinations->pluck('name')->join(', ') }}</p>

            <table class="mt-6 w-full text-sm">
                <thead><tr class="border-b border-slate-200 text-left text-xs text-slate-400 uppercase"><th class="py-2">Item</th><th class="py-2 text-right">Harga</th><th class="py-2 text-right">Qty</th><th class="py-2 text-right">Subtotal</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-2.5">Paket {{ $order->package->name }}</td><td class="text-right">@rupiah($order->price_per_pax)</td><td class="text-right">{{ $order->pax }}</td><td class="text-right">@rupiah($order->price_per_pax * $order->pax)</td></tr>
                    @foreach ($order->addons as $addon)
                        <tr><td class="py-2.5">{{ $addon->name }}</td><td class="text-right">@rupiah($addon->pivot->price)</td><td class="text-right">{{ $addon->pivot->quantity }}</td><td class="text-right">@rupiah($addon->pivot->subtotal)</td></tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-200 font-semibold"><td colspan="3" class="py-2.5 text-right">Total</td><td class="text-right">@rupiah($order->total_price)</td></tr>
                    <tr><td colspan="3" class="py-1 text-right text-slate-500">Sudah dibayar (terverifikasi)</td><td class="text-right">@rupiah($paid)</td></tr>
                    <tr class="font-semibold text-rose-600"><td colspan="3" class="py-1 text-right">Sisa</td><td class="text-right">@rupiah(max(0, $order->total_price - $paid))</td></tr>
                </tfoot>
            </table>

            {{-- Tim perjalanan (mitra yang sudah konfirmasi). --}}
            @php($tim = $order->partnerTeam()->whereIn('status', ['diterima', 'selesai']))
            @if ($tim->isNotEmpty())
                <h2 class="mt-6 text-xs font-semibold tracking-wide text-slate-400 uppercase">Tim perjalanan</h2>
                <ul class="mt-2 space-y-1 text-sm">
                    @foreach ($tim as $task)
                        <li>
                            <span class="font-semibold">{{ \App\Models\Partner::TYPES[$task->role] ?? $task->role }}:</span>
                            {{ $task->role === 'penginapan' ? ($task->partner->accommodation?->name ?? $task->partner->name) : $task->partner->name }}
                            · {{ $task->starts_at->translatedFormat('j M Y H.i') }}@if ($task->partner_note) · {{ $task->partner_note }}@endif
                            · {{ $task->partner->phone }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="m-8 rounded-2xl border border-dashed border-slate-300 p-4 text-xs text-slate-500">
            Tunjukkan e-voucher ini ke pemandu saat penjemputan. Pelunasan paling lambat H-1 ke {{ config('wisata.bank.name') }} {{ config('wisata.bank.number') }} a.n. {{ config('wisata.bank.holder') }}.
            Dicetak {{ now()->translatedFormat('j F Y H:i') }}.
        </div>
    </div>
</div>
</body>
</html>
