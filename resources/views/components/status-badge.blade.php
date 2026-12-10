{{-- Pemakaian: <x-status-badge :status="$booking->status" :label="$booking->statusLabel()" /> --}}
@props(['status', 'label' => null])

@php
    $colors = [
        // status booking
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'confirmed' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'done' => 'bg-brand-50 text-brand-700 ring-brand-600/20',
        'cancelled' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        // status pembayaran
        'verified' => 'bg-brand-50 text-brand-700 ring-brand-600/20',
        'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        // status tugas mitra
        'baru' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'diterima' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'selesai' => 'bg-brand-50 text-brand-700 ring-brand-600/20',
        'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'dibatalkan' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset whitespace-nowrap', $colors[$status] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20']) }}>
    <span class="size-1.5 rounded-full bg-current"></span>
    {{ $label ?? ucfirst($status) }}
</span>
