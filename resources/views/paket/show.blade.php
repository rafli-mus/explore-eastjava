@extends('layouts.site')

@section('title', $package->name)
@section('overlay_nav', true)

@section('content')
    @php($itinerary = collect($package->itinerary ?? [])->keyBy('day'))

    {{-- ================= Header foto ================= --}}
    <section class="relative flex min-h-[72vh] items-end overflow-hidden bg-brand-950 text-white">
        <x-cover :src="$package->coverUrl()" alt="" seed="Kota & Rekreasi" class="absolute! inset-0 size-full" />
        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/50 to-brand-950/30"></div>
        @if ($package->photo && ($kredit = \App\Support\Foto::kredit('paket/'.$package->slug)))
            <p class="absolute right-4 bottom-3 z-10 max-w-[60%] truncate text-right text-[11px] text-white/55" data-kecil>{{ $kredit }}</p>
        @endif
        <div class="container-site relative pt-32 pb-12">
            <a href="{{ route('paket.index') }}" class="text-sm text-white/60 hover:text-white">← Semua paket</a>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="chip bg-sun text-brand-950">{{ $package->typeLabel() }}</span>
                <span class="chip bg-white/15 text-white backdrop-blur">{{ $package->durationLabel() }}</span>
                @if ($package->reviews_count)
                    <span class="chip bg-white/15 text-white backdrop-blur">★ {{ number_format($package->reviews_avg_rating, 1, ',', '') }} · {{ $package->reviews_count }} ulasan</span>
                @endif
            </div>
            <h1 class="mt-4 max-w-4xl font-display text-5xl leading-tight font-semibold md:text-6xl">{{ $package->name }}</h1>
            <p class="mt-4 max-w-2xl text-lg text-white/80">{{ $package->summary }}</p>
            {{-- Bagikan paket --}}
            <div class="mt-6 flex flex-wrap items-center gap-2 text-sm">
                <span class="text-white/60">Bagikan:</span>
                <a href="https://wa.me/?text={{ urlencode($package->name.' - '.route('paket.show', $package)) }}" target="_blank" rel="noopener" class="chip bg-white/15 text-white backdrop-blur hover:bg-white/25">WhatsApp</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('paket.show', $package)) }}" target="_blank" rel="noopener" class="chip bg-white/15 text-white backdrop-blur hover:bg-white/25">Facebook</a>
                <button type="button" data-copy-link="{{ route('paket.show', $package) }}" class="chip bg-white/15 text-white backdrop-blur hover:bg-white/25">Salin link</button>
            </div>
        </div>
    </section>

    <section class="container-site mt-10 grid gap-10 lg:grid-cols-[1fr_380px]">
        <div class="min-w-0">
            {{-- Fakta singkat --}}
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                @foreach ([
                    ['Durasi', $package->durationLabel()],
                    ['Destinasi', $package->destinations->count().' tempat'],
                    ['Peserta', $package->min_pax.'–'.$package->max_pax.' orang'],
                    [$package->isOpenTrip() ? 'Jadwal' : 'Titik kumpul', $package->isOpenTrip() ? ($package->schedule ?? '-') : ($package->meeting_point ?? 'Fleksibel')],
                ] as [$label, $value])
                    <div class="card rounded-2xl p-4">
                        <p class="text-xs text-slate-400">{{ $label }}</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <p class="mt-8 text-lg leading-relaxed whitespace-pre-line text-slate-600">{{ $package->description }}</p>

            {{-- ================= Itinerary per hari ================= --}}
            <h2 class="mt-12 font-display text-3xl font-semibold text-slate-900">Itinerary</h2>
            <ol class="relative mt-6 space-y-8 border-l-2 border-dashed border-brand-200 pl-8">
                @for ($day = 1; $day <= $package->duration_days; $day++)
                    @php($plan = $itinerary->get($day))
                    <li class="relative">
                        <span class="absolute top-0 -left-[3.05rem] grid size-10 place-items-center rounded-full bg-brand-600 font-display text-sm font-semibold text-white ring-4 ring-sand">H{{ $day }}</span>
                        <p class="text-xs font-bold tracking-widest text-brand-600 uppercase">Hari {{ $day }}</p>
                        <h3 class="font-display text-xl font-semibold text-slate-900">{{ $plan['title'] ?? 'Hari '.$day }}</h3>

                        @if (! empty($plan['activities']))
                            <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                                @foreach ($plan['activities'] as $activity)
                                    <li class="flex gap-2"><span class="mt-2 size-1.5 shrink-0 rounded-full bg-sun"></span>{{ $activity }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($perDay->has($day))
                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                @foreach ($perDay->get($day) as $destination)
                                    <a href="{{ route('destinasi.show', $destination) }}" class="group card flex items-center gap-3 overflow-hidden rounded-2xl p-2 pr-4 transition hover:border-brand-300">
                                        <x-cover :src="$destination->photoUrl()" alt="" :seed="$destination->category->name" class="size-16 shrink-0 rounded-xl" />
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-semibold text-slate-900 group-hover:text-brand-700">{{ $destination->name }}</span>
                                            <span class="block text-xs text-slate-500">{{ $destination->category->name }} · Kec. {{ $destination->kecamatan }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </li>
                @endfor
            </ol>

            {{-- ================= Termasuk / tidak ================= --}}
            <div class="mt-12 grid gap-5 md:grid-cols-2">
                <div class="card rounded-3xl p-6">
                    <h3 class="font-display text-xl font-semibold text-slate-900">Sudah termasuk</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        @foreach ($package->includeList() as $item)
                            <li class="flex gap-2.5"><span class="grid size-5 shrink-0 place-items-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">✓</span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="card rounded-3xl p-6">
                    <h3 class="font-display text-xl font-semibold text-slate-900">Belum termasuk</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        @forelse ($package->excludeList() as $item)
                            <li class="flex gap-2.5"><span class="grid size-5 shrink-0 place-items-center rounded-full bg-rose-100 text-xs font-bold text-rose-600">✕</span>{{ $item }}</li>
                        @empty
                            <li class="text-slate-400">-</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- ================= Perlu dibawa & kebijakan ================= --}}
            <div class="mt-12 grid gap-5 md:grid-cols-2">
                <div class="card rounded-3xl p-6">
                    <h3 class="font-display text-xl font-semibold text-slate-900">Yang perlu dibawa</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        @foreach ($bring as $item)
                            <li class="flex gap-2.5"><span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-sun"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="card rounded-3xl p-6">
                    <h3 class="font-display text-xl font-semibold text-slate-900">Kebijakan pemesanan</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        <li class="flex gap-2.5"><span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-brand-500"></span>Pesan paling cepat H-{{ config('wisata.min_days_before') }}, paling lama {{ config('wisata.max_days_ahead') / 30 }} bulan sebelumnya.</li>
                        <li class="flex gap-2.5"><span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-brand-500"></span>DP minimal {{ config('wisata.dp_percent') }}% dalam {{ config('wisata.payment_deadline_hours') }} jam, pelunasan sebelum berangkat.</li>
                        <li class="flex gap-2.5"><span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-brand-500"></span>Batal gratis sebelum ada pembayaran terverifikasi.</li>
                        <li class="flex gap-2.5"><span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-brand-500"></span>Jika destinasi ditutup pengelola (cuaca/aktivitas vulkanik), diganti destinasi lain setara.</li>
                    </ul>
                </div>
            </div>

            {{-- ================= Penginapan ================= --}}
            <h2 class="mt-12 font-display text-3xl font-semibold text-slate-900">Penginapan</h2>
            @if ($acc = $package->accommodation)
                <div class="card mt-5 grid overflow-hidden rounded-3xl md:grid-cols-[240px_1fr]">
                    <x-cover :src="$acc->photoUrl()" :alt="$acc->name" seed="Kota & Rekreasi" class="h-48 md:h-full" />
                    <div class="p-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="chip bg-brand-50 text-brand-700">{{ $acc->typeLabel() }}</span>
                            @if ($acc->stars)
                                <span class="text-sm text-amber-500">{{ str_repeat('★', $acc->stars) }}</span>
                            @endif
                        </div>
                        <h3 class="mt-2 font-display text-2xl font-semibold text-slate-900">{{ $acc->name }}</h3>
                        <p class="text-sm text-slate-500">Kec. {{ $acc->kecamatan }}, {{ $acc->kabupaten }} · {{ $package->duration_nights }} malam</p>
                        <p class="mt-3 text-sm text-slate-600">{{ $acc->description }}</p>
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach ($acc->facilityList() as $facility)
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600">{{ $facility }}</span>
                            @endforeach
                        </div>
                        <p class="mt-4 text-sm text-slate-500">Harga kamar ±<strong class="text-slate-900">@rupiah($acc->price_per_night)</strong>/malam (sudah termasuk di harga paket)</p>
                    </div>
                </div>
            @else
                <div class="card mt-5 rounded-3xl p-6 text-sm text-slate-500">Paket ini tidak menginap (one day trip). Butuh hotel? Lihat <a href="{{ route('penginapan.index') }}" class="font-semibold text-brand-700 underline">daftar penginapan mitra</a>.</div>
            @endif

            {{-- ================= Add-on ================= --}}
            @if ($addons->isNotEmpty())
                <h2 class="mt-12 font-display text-3xl font-semibold text-slate-900">Tambahan opsional</h2>
                <p class="mt-2 text-slate-500">Bisa dipilih saat mengisi form pemesanan.</p>
                <div class="mt-5 grid gap-3 md:grid-cols-2">
                    @foreach ($addons as $addon)
                        <div @class(['card flex gap-4 rounded-2xl p-4', 'border-sun! bg-amber-50/50' => $addon->destination !== null])>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-slate-900">{{ $addon->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $addon->description }}</p>
                            </div>
                            <p class="shrink-0 text-right text-sm font-semibold text-brand-700">@rupiah($addon->price)<span class="block text-xs font-normal text-slate-400">/{{ $addon->unit }}</span></p>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- ================= Ulasan ================= --}}
            @if ($reviews->isNotEmpty())
                <h2 class="mt-12 font-display text-3xl font-semibold text-slate-900">Ulasan</h2>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    @foreach ($reviews as $review)
                        <div class="card rounded-2xl p-5">
                            <div class="flex items-center gap-3">
                                @include('partials.avatar', ['user' => $review->user])
                                <div class="flex-1 text-sm">
                                    <p class="font-semibold text-slate-900">{{ $review->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $review->created_at->translatedFormat('j F Y') }}</p>
                                </div>
                                @include('partials.stars', ['rating' => $review->rating, 'size' => 'size-3.5'])
                            </div>
                            <p class="mt-3 text-sm text-slate-600">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ================= Kotak pesan (sticky) ================= --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="card rounded-3xl p-6 shadow-xl shadow-brand-900/5">
                <p class="text-sm text-slate-500">{{ $package->isOpenTrip() ? 'Harga flat per orang' : 'Mulai dari, per orang' }}</p>
                <p class="font-display text-4xl font-semibold text-brand-700">@rupiah($package->price)</p>
                <p class="mt-1 text-xs text-slate-400">{{ $package->typeLabel() }} · {{ $package->min_pax }}–{{ $package->max_pax }} orang · harga perkiraan, dicek {{ config('wisata.price_checked') }}</p>

                @if ($package->prices->isNotEmpty())
                    {{-- Tabel harga bertingkat private trip --}}
                    <table class="mt-5 w-full text-sm">
                        <thead><tr class="text-left text-xs text-slate-400"><th class="pb-2 font-medium">Peserta</th><th class="pb-2 text-right font-medium">Harga / orang</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($package->prices as $i => $tier)
                                @php($next = $package->prices[$i + 1] ?? null)
                                <tr>
                                    <td class="py-2 text-slate-600">{{ $tier->min_pax }}{{ $next ? '–'.($next->min_pax - 1) : '+' }} orang</td>
                                    <td class="py-2 text-right font-semibold">@rupiah($tier->price)</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <dl class="mt-5 space-y-3 border-t border-dashed border-slate-200 pt-5 text-sm">
                    @if ($package->isOpenTrip())
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Jadwal</dt><dd class="text-right font-semibold">{{ $package->schedule }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt class="text-slate-500">DP minimal</dt><dd class="font-semibold">{{ config('wisata.dp_percent') }}%</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Penginapan</dt><dd class="text-right font-semibold">{{ $package->accommodation?->name ?? '-' }}</dd></div>
                </dl>

                @auth
                    @can('admin')
                        <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-dark mt-6 w-full rounded-full">Edit paket (admin)</a>
                    @else
                        <a href="{{ route('orders.create', ['paket' => $package->slug]) }}" class="btn btn-primary btn-lg mt-6 w-full rounded-full">Pesan paket ini</a>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg mt-6 w-full rounded-full">Masuk untuk memesan</a>
                    <p class="mt-3 text-center text-xs text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand-700">Daftar gratis</a></p>
                @endauth

                <p class="mt-5 rounded-2xl bg-brand-50 p-3 text-xs text-brand-800">Pesan minimal H-{{ config('wisata.min_days_before') }}. Batal gratis selama belum ada pembayaran terverifikasi.</p>
            </div>
        </aside>
    </section>

    @if ($others->isNotEmpty())
        <section class="container-site mt-20">
            <h2 class="font-display text-3xl font-semibold text-slate-900">Paket lain yang mirip</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($others as $other)
                    @include('partials.package-card', ['package' => $other])
                @endforeach
            </div>
        </section>
    @endif
@endsection
