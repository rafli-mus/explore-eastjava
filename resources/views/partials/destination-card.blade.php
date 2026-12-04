{{-- Kartu destinasi bergaya foto penuh. @include('partials.destination-card', ['destination' => $d, 'height' => 'h-72']) --}}
<a href="{{ route('destinasi.show', $destination) }}" class="group relative block h-full overflow-hidden rounded-3xl shadow-sm">
    <x-cover :src="$destination->photoUrl()" :alt="$destination->photo ? $destination->name : ''" :seed="$destination->category?->name" class="{{ $height ?? 'h-72' }} transition duration-700 group-hover:scale-105" />
    <div class="photo-shade pointer-events-none absolute inset-0"></div>
    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
        @if ($destination->is_hidden_gem)
            <span class="chip bg-sun text-brand-950">Tersembunyi</span>
        @endif
        @if ($destination->is_addon)
            <span class="chip bg-white/90 text-brand-800">{{ $destination->kabupaten }}</span>
        @endif
    </div>
    <div class="absolute inset-x-0 bottom-0 p-5 text-white">
        <p class="text-[11px] font-semibold tracking-widest text-white/70 uppercase">{{ $destination->category?->name }}</p>
        <h3 class="mt-1 font-display text-xl leading-snug font-semibold">{{ $destination->name }}</h3>
        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-white/80">
            <span class="inline-flex items-center gap-1">
                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-6.3-7-11a7 7 0 1 1 14 0c0 4.7-7 11-7 11Z"/></svg>
                Kec. {{ $destination->kecamatan }}
            </span>
            <span class="rounded-full bg-white/15 px-2 py-0.5 backdrop-blur">{{ $destination->ticket_price ? 'Tiket ±'.number_format($destination->ticket_price, 0, ',', '.') : 'Gratis' }}</span>
        </div>
    </div>
</a>
