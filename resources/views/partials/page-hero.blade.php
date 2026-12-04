{{-- Judul halaman publik. @include('partials.page-hero', ['eyebrow' => '..', 'title' => '..', 'subtitle' => '..']) --}}
<section class="container-site pt-12 pb-8">
    <p class="section-eyebrow">{{ $eyebrow }}</p>
    <h1 class="mt-2 max-w-3xl font-display text-4xl leading-tight font-semibold tracking-tight text-slate-900 md:text-5xl">{!! $title !!}</h1>
    @isset($subtitle)
        <p class="mt-3 max-w-2xl text-slate-500">{{ $subtitle }}</p>
    @endisset
</section>
