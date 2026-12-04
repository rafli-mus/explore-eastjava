{{--
    Kartu angka ringkasan.
    @include('partials.stat', ['label' => '...', 'value' => '...', 'hint' => '...', 'icon' => 'path-svg', 'tone' => 'brand|sky|amber|violet', 'trend' => 12])
--}}
@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-700',
        'sky' => 'bg-sky-50 text-sky-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'violet' => 'bg-violet-50 text-violet-700',
        'rose' => 'bg-rose-50 text-rose-700',
    ];
@endphp
<div class="card p-5">
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        @isset($icon)
            <span class="grid size-10 shrink-0 place-items-center rounded-xl {{ $tones[$tone ?? 'brand'] }}">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
            </span>
        @endisset
    </div>
    <p class="mt-1 font-display text-3xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
    <div class="mt-2 flex items-center gap-2 text-xs">
        @if (isset($trend) && $trend !== null)
            <span class="chip {{ $trend >= 0 ? 'bg-brand-50 text-brand-700' : 'bg-rose-50 text-rose-600' }} py-0.5">
                {{ $trend >= 0 ? '▲' : '▼' }} {{ abs($trend) }}%
            </span>
        @endif
        @isset($hint)
            <span class="text-slate-400">{{ $hint }}</span>
        @endisset
    </div>
</div>
