@extends('layouts.site')

@section('title', 'Penginapan Mitra')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Penginapan Mitra',
        'title' => 'Tempat istirahat <span class="text-brand-600">dekat titik awal trip.</span>',
        'subtitle' => 'Dari homestay di bibir kaldera Bromo sampai kamp selancar G-Land. Harga per malam adalah estimasi dan sudah termasuk di paket yang memakainya.',
    ])

    <section class="container-site">
        <form method="GET" class="card grid gap-3 rounded-3xl p-4 md:grid-cols-[2fr_1fr_1fr_1fr_auto]">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kecamatan…" class="input">
            <select name="tipe" class="input">
                <option value="">Semua tipe</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(request('tipe') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="budget" class="input">
                <option value="">Semua harga</option>
                @foreach ([250000 => '≤ Rp250 rb', 500000 => '≤ Rp500 rb', 1000000 => '≤ Rp1 jt'] as $value => $label)
                    <option value="{{ $value }}" @selected((string) request('budget') === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="urut" class="input">
                <option value="">Termurah</option>
                <option value="termahal" @selected(request('urut') === 'termahal')>Termahal</option>
            </select>
            <button class="btn btn-primary">Cari</button>
        </form>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($accommodations as $acc)
                <article class="card flex flex-col overflow-hidden rounded-3xl">
                    <x-cover :src="$acc->photoUrl()" :alt="$acc->name" :seed="$acc->type === 'resort' || $acc->type === 'villa' ? 'Pantai' : 'Hutan & Taman Nasional'" class="h-48">
                        <span class="chip absolute top-4 left-4 bg-white/90 text-brand-800">{{ $acc->typeLabel() }}</span>
                        @if ($acc->photo && ($kredit = \App\Support\Foto::kredit('penginapan/'.$acc->slug)))
                            <span class="absolute inset-x-0 bottom-0 truncate bg-gradient-to-t from-black/60 to-transparent px-4 pt-6 pb-2 text-[11px] text-white/75" data-kecil>{{ $kredit }}</span>
                        @endif
                    </x-cover>
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="font-display text-xl font-semibold text-slate-900">{{ $acc->name }}</h2>
                            @if ($acc->stars)
                                <span class="shrink-0 text-sm text-amber-500">{{ str_repeat('★', $acc->stars) }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-500">Kec. {{ $acc->kecamatan }}, {{ $acc->kabupaten }}</p>
                        <p class="mt-3 line-clamp-2 text-sm text-slate-600">{{ $acc->description }}</p>
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach (array_slice($acc->facilityList(), 0, 4) as $facility)
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600">{{ $facility }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto pt-5">
                            <p class="font-display text-2xl font-semibold text-brand-700">@rupiah($acc->price_per_night)<span class="font-sans text-xs font-normal text-slate-400"> /malam</span></p>
                            @if ($acc->packages->isNotEmpty())
                                <p class="mt-2 text-xs text-slate-500">Dipakai di:
                                    @foreach ($acc->packages as $p)
                                        <a href="{{ route('paket.show', $p) }}" class="font-semibold text-brand-700 hover:underline">{{ $p->name }}</a>@if (! $loop->last), @endif
                                    @endforeach
                                </p>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="card col-span-full rounded-3xl p-12 text-center text-slate-500">Tidak ada penginapan yang cocok.</div>
            @endforelse
        </div>
    </section>
@endsection
