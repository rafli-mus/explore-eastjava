@extends('layouts.panel')

@section('title', 'Pesan Paket Wisata')

@section('content')
    @php
        $minDate = today()->addDays(config('wisata.min_days_before'))->toDateString();
        $maxDate = today()->addDays(config('wisata.max_days_ahead'))->toDateString();
    @endphp

    <form method="POST" action="{{ route('orders.store') }}" data-order-form data-price="{{ $package->price }}" data-tiers='@json($package->prices->map->only(['min_pax', 'price']))' data-dp-percent="{{ config('wisata.dp_percent') }}"
          class="grid gap-6 xl:grid-cols-[1fr_380px]" novalidate>
        @csrf
        <input type="hidden" name="package_id" value="{{ $package->id }}">

        <div class="space-y-6">
            {{-- Paket yang dipilih --}}
            <div class="card flex flex-col overflow-hidden sm:flex-row">
                <x-cover :src="$package->coverUrl()" :alt="$package->name" class="h-40 sm:h-auto sm:w-56" />
                <div class="flex-1 p-5">
                    <p class="text-xs font-bold tracking-widest text-brand-600 uppercase">{{ $package->typeLabel() }} · {{ $package->durationLabel() }}</p>
                    @if ($package->isOpenTrip())<p class="text-xs text-amber-700">Jadwal: {{ $package->schedule }}</p>@endif
                    <h2 class="mt-1 font-display text-2xl font-semibold text-slate-900">{{ $package->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $package->destinations->pluck('name')->join(', ', ' & ') }}</p>
                    <p class="mt-2 text-sm text-slate-500">Penginapan: <strong class="text-slate-700">{{ $package->accommodation?->name ?? 'Tanpa menginap' }}</strong></p>
                    <a href="{{ route('paket.show', $package) }}" class="mt-2 inline-block text-sm font-semibold text-brand-700 hover:underline">Lihat detail & itinerary</a>
                </div>
            </div>

            {{-- 1. Jadwal & peserta --}}
            <div class="card p-6">
                <h3 class="font-display text-xl font-semibold text-slate-900">1. Jadwal & peserta</h3>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="travel_date" class="label">Tanggal berangkat</label>
                        <input id="travel_date" type="date" name="travel_date" value="{{ old('travel_date') }}" min="{{ $minDate }}" max="{{ $maxDate }}" class="input @error('travel_date') input-error @enderror">
                        <p class="mt-1 text-xs text-slate-400">Paling cepat H-{{ config('wisata.min_days_before') }}.</p>
                        @error('travel_date') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="pax" class="label">Jumlah peserta</label>
                        <input id="pax" type="number" name="pax" value="{{ old('pax', $package->min_pax) }}" min="{{ $package->min_pax }}" max="{{ $package->max_pax }}" class="input @error('pax') input-error @enderror">
                        <p class="mt-1 text-xs text-slate-400">{{ $package->min_pax }}–{{ $package->max_pax }} orang.</p>
                        @error('pax') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- 2. Add-on --}}
            <div class="card p-6">
                <h3 class="font-display text-xl font-semibold text-slate-900">2. Tambahan (opsional)</h3>
                <div class="mt-5 grid gap-3 md:grid-cols-2">
                    @foreach ($addons as $addon)
                        <label class="flex cursor-pointer gap-3 rounded-2xl border border-slate-200 p-4 transition has-checked:border-brand-500 has-checked:bg-brand-50/60 hover:border-slate-300">
                            <input type="checkbox" name="addons[]" value="{{ $addon->id }}" data-name="{{ $addon->name }}" data-price="{{ $addon->price }}" data-unit="{{ $addon->unit }}"
                                   @checked(in_array($addon->id, old('addons', []))) class="mt-1 size-4 shrink-0 accent-brand-600">
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-semibold text-slate-900">{{ $addon->name }}</span>
                                <span class="block text-xs text-slate-500">{{ $addon->description }}</span>
                            </span>
                            <span class="shrink-0 text-right text-sm font-semibold text-brand-700">@rupiah($addon->price)<span class="block text-[11px] font-normal text-slate-400">/{{ $addon->unit }}</span></span>
                        </label>
                    @endforeach
                </div>
                @error('addons') <p class="error-text">{{ $message }}</p> @enderror
                @error('addons.*') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            {{-- 3. Kontak --}}
            <div class="card p-6">
                <h3 class="font-display text-xl font-semibold text-slate-900">3. Kontak & penjemputan</h3>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="contact_name" class="label">Nama pemesan</label>
                        <input id="contact_name" name="contact_name" value="{{ old('contact_name', auth()->user()->name) }}" class="input @error('contact_name') input-error @enderror">
                        @error('contact_name') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="contact_phone" class="label">No. WhatsApp</label>
                        <input id="contact_phone" name="contact_phone" value="{{ old('contact_phone', auth()->user()->phone) }}" placeholder="08xxxxxxxxxx" class="input @error('contact_phone') input-error @enderror">
                        @error('contact_phone') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="pickup_point" class="label">Titik jemput</label>
                        <input id="pickup_point" name="pickup_point" list="pickup-list" value="{{ old('pickup_point', $package->meeting_point) }}" class="input @error('pickup_point') input-error @enderror">
                        <datalist id="pickup-list">
                            @foreach (['Bandara Juanda Surabaya', 'Stasiun Surabaya Gubeng', 'Stasiun Malang', 'Bandara Malang', 'Hotel di Malang/Batu', 'Stasiun Ketapang Banyuwangi', 'Hotel di kota Banyuwangi'] as $point)
                                <option value="{{ $point }}">
                            @endforeach
                        </datalist>
                        @error('pickup_point') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="notes" class="label">Catatan (opsional)</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Alergi makanan, butuh kursi bayi, dll." class="input @error('notes') input-error @enderror">{{ old('notes') }}</textarea>
                        @error('notes') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan harga (dihitung JS, server tetap menghitung ulang) --}}
        <aside class="xl:sticky xl:top-24 xl:self-start">
            <div class="card overflow-hidden">
                <div class="bg-ocean p-5 text-white">
                    <p class="text-xs text-white/60">Ringkasan pesanan</p>
                    <p class="mt-1 font-display text-lg font-semibold">{{ $package->name }}</p>
                    <p class="mt-1 text-sm text-white/70" data-out="date">Pilih tanggal</p>
                </div>
                <dl class="space-y-3 p-5 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Harga per orang</dt><dd class="font-semibold" data-out="per">-</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Paket × <span data-out="pax">0</span> orang</dt><dd class="font-semibold" data-out="base">-</dd></div>
                    <div data-out="addons" class="space-y-2"></div>
                    <div class="flex justify-between gap-3 border-t border-dashed border-slate-200 pt-3 text-base"><dt class="font-semibold text-slate-900">Total</dt><dd class="font-display text-2xl font-semibold text-brand-700" data-out="total">-</dd></div>
                    <div class="flex justify-between gap-3 rounded-xl bg-amber-50 px-3 py-2 text-amber-900"><dt>DP minimal {{ config('wisata.dp_percent') }}%</dt><dd class="font-semibold" data-out="dp">-</dd></div>
                </dl>
                <div class="border-t border-slate-100 p-5">
                    <button class="btn btn-primary btn-lg w-full">Buat pesanan</button>
                    <p class="mt-3 text-center text-xs text-slate-400">Bayar dalam {{ config('wisata.payment_deadline_hours') }} jam setelah pesanan dibuat.</p>
                </div>
            </div>
        </aside>
    </form>
@endsection
