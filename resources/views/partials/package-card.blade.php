{{-- Kartu paket wisata. @include('partials.package-card', ['package' => $package]) --}}
<a href="{{ route('paket.show', $package) }}" class="group card card-hover flex h-full flex-col overflow-hidden rounded-3xl">
    <x-cover :src="$package->coverUrl()" :alt="$package->name" seed="Kota & Rekreasi" class="h-56">
        <div class="photo-shade absolute inset-0 opacity-70 transition group-hover:opacity-90"></div>
        <div class="absolute top-4 left-4 flex flex-wrap gap-1.5">
            <span @class(['chip backdrop-blur', 'bg-sun text-brand-950' => $package->isOpenTrip(), 'bg-brand-700/90 text-white' => ! $package->isOpenTrip()])>{{ $package->typeLabel() }}</span>
            <span class="chip bg-white/90 text-brand-800 backdrop-blur">{{ $package->durationLabel() }}</span>
        </div>
        @if ($package->is_featured)
            <span class="chip absolute top-4 right-4 bg-white text-amber-600">★ Favorit</span>
        @endif
        <div class="absolute inset-x-4 bottom-4 flex flex-wrap gap-1.5">
            @foreach ($package->destinations->take(3) as $d)
                <span class="rounded-full bg-black/35 px-2.5 py-1 text-[11px] font-medium text-white backdrop-blur">{{ Str::limit($d->name, 22) }}</span>
            @endforeach
            @if ($package->destinations->count() > 3)
                <span class="rounded-full bg-black/35 px-2.5 py-1 text-[11px] font-medium text-white backdrop-blur">+{{ $package->destinations->count() - 3 }}</span>
            @endif
        </div>
    </x-cover>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="line-clamp-2 min-h-[3.5rem] font-display text-xl leading-snug font-semibold text-slate-900 group-hover:text-brand-700">{{ $package->name }}</h3>
        <p class="mt-1.5 line-clamp-2 min-h-[2.5rem] text-sm text-slate-500">{{ $package->summary }}</p>
        {{-- Selalu 2 baris info supaya semua kartu sama tinggi --}}
        <div class="mt-4 mb-5 space-y-1.5 text-xs text-slate-500">
            <div class="flex items-center justify-between gap-3">
                <span class="inline-flex min-w-0 items-center gap-1.5">
                    <svg class="size-4 shrink-0 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M3 20V8l9-5 9 5v12M9 20v-6h6v6"/></svg>
                    <span class="truncate">{{ $package->accommodation?->name ?? 'Tanpa menginap' }}</span>
                </span>
                @if (($package->reviews_count ?? 0) > 0)
                    <span class="inline-flex shrink-0 items-center gap-1">@include('partials.stars', ['rating' => $package->reviews_avg_rating, 'size' => 'size-3.5']) ({{ $package->reviews_count }})</span>
                @endif
            </div>
            <span class="flex items-center gap-1.5">
                <svg class="size-4 shrink-0 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M8 3v4m8-4v4M4 9h16M5 5h14v15H5z"/></svg>
                <span class="truncate">{{ $package->isOpenTrip() ? ($package->schedule ?? 'Jadwal menyesuaikan') : 'Jadwal bebas · '.$package->min_pax.'–'.$package->max_pax.' orang' }}</span>
            </span>
        </div>
        <div class="mt-auto flex items-end justify-between border-t border-dashed border-slate-200 pt-4">
            <div>
                <p class="text-[11px] text-slate-400">{{ $package->isOpenTrip() ? 'Harga flat' : 'Mulai dari' }}</p>
                <p class="font-display text-2xl font-semibold text-brand-700">@rupiah($package->price)<span class="font-sans text-xs font-normal text-slate-400"> /orang</span></p>
            </div>
            <span class="grid size-10 place-items-center rounded-full bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
        </div>
    </div>
</a>
