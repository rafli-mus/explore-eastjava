{{--
    Foto sampul dengan cadangan (fallback) bila destinasi belum punya foto.
    <x-cover :src="$destination->photoUrl()" :alt="$destination->name" :seed="$destination->category?->name" class="h-56" />
--}}
@props(['src' => null, 'alt' => '', 'seed' => '', 'sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw', 'eager' => false])

@php
    // Gradasi cadangan dipilih berdasarkan kategori supaya tetap enak dilihat.
    $gradients = [
        'Gunung & Kawah' => 'from-slate-700 via-brand-800 to-sun/70',
        'Pantai' => 'from-sky-500 via-brand-500 to-amber-200',
        'Pulau & Bawah Laut' => 'from-cyan-600 via-sky-500 to-brand-300',
        'Air Terjun' => 'from-emerald-700 via-brand-600 to-cyan-300',
        'Hutan & Taman Nasional' => 'from-emerald-900 via-emerald-700 to-lime-400',
        'Budaya & Desa Wisata' => 'from-rose-800 via-orange-600 to-amber-300',
        'Agrowisata & Kopi' => 'from-stone-800 via-amber-800 to-lime-500',
        'Religi & Sejarah' => 'from-indigo-900 via-violet-700 to-amber-300',
        'Kota & Rekreasi' => 'from-brand-800 via-teal-600 to-sun',
    ];
    $gradient = $gradients[$seed] ?? 'from-brand-800 via-brand-600 to-sun';
@endphp

<div {{ $attributes->class('relative overflow-hidden bg-slate-200') }}>
    @if ($src)
        <x-foto :src="$src" :alt="$alt" :sizes="$sizes" :eager="$eager" class="absolute inset-0 size-full object-cover" />
    @else
        <div class="absolute inset-0 flex items-end bg-gradient-to-br {{ $gradient }} p-5">
            <svg class="absolute inset-x-0 bottom-0 w-full text-white/15" viewBox="0 0 400 120" preserveAspectRatio="none" fill="currentColor">
                <path d="M0 120V70l60-40 50 30 70-55 80 60 50-30 90 50v35z"/>
            </svg>
            <span class="relative font-display text-xl leading-tight font-semibold text-white/90 drop-shadow">{{ $alt }}</span>
        </div>
    @endif
    {{ $slot }}
</div>
