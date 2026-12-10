{{-- Lockup merek: lambang + tulisan "Explore" asli dari logo + "EAST JAVA".
     $light = true untuk latar gelap/foto (tulisan putih). --}}
@php($light = $light ?? true)
<span class="flex items-center gap-2.5">
    @include('partials.logo')
    <span class="flex flex-col items-start leading-none">
        <img src="{{ asset($light ? 'images/logo-word-white.png' : 'images/logo-word.png') }}" alt="{{ config('wisata.name') }}" class="{{ $size ?? 'h-8' }} w-auto">
        <span class="mt-0.5 text-[11px] font-bold tracking-[0.18em] whitespace-nowrap uppercase sm:tracking-[0.35em] {{ $light ? 'text-white/70' : 'text-brand-800/70' }}">{{ $sub ?? 'East Java' }}</span>
    </span>
</span>
