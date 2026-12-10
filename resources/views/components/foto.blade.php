{{--
    Foto responsif: <img> dengan srcset WebP (800/1600/2400 px) bila varian tersedia.
    <x-foto :src="$destination->photoUrl()" :alt="$destination->name" sizes="(min-width: 1024px) 33vw, 100vw" class="size-full object-cover" />
    Foto di layar pertama (hero) pakai :eager="true".
--}}
@props(['src', 'alt' => '', 'sizes' => '100vw', 'eager' => false])

@php($srcset = \App\Support\Foto::srcset($src))
<img src="{{ $src }}" alt="{{ $alt }}"
     @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
     loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
     @if ($eager) fetchpriority="high" @endif
     {{ $attributes }}>
