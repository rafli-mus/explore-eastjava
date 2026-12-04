{{-- @include('partials.stars', ['rating' => 4.3, 'size' => 'size-4']) --}}
@php($value = (float) ($rating ?? 0))
<span class="stars" title="{{ number_format($value, 1, ',', '') }} dari 5">
    @for ($i = 1; $i <= 5; $i++)
        @php($fill = max(0, min(1, $value - $i + 1)))
        <span class="relative inline-block {{ $size ?? 'size-4' }}">
            <svg class="absolute inset-0 size-full text-slate-200" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>
            <span class="absolute inset-0 overflow-hidden" style="width: {{ $fill * 100 }}%">
                <svg class="{{ $size ?? 'size-4' }}" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>
            </span>
        </span>
    @endfor
</span>
