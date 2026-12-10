@extends('layouts.panel')

@section('title', $package->exists ? 'Edit Paket' : 'Tambah Paket')

@section('content')
    @php
        $plan = collect($package->itinerary ?? [])->keyBy('day');
        $field = fn ($name, $default = null) => old($name, $package->$name ?? $default);
    @endphp

    <form method="POST" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}" enctype="multipart/form-data"
          class="mx-auto max-w-6xl space-y-6" data-package-form novalidate>
        @csrf
        @if ($package->exists) @method('PUT') @endif

        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            {{-- Informasi dasar --}}
            <div class="card space-y-5 p-6">
                <h2 class="page-title">{{ $package->exists ? 'Edit '.$package->name : 'Tambah Paket Wisata' }}</h2>
                <div>
                    <label for="name" class="label">Nama paket</label>
                    <input id="name" name="name" value="{{ $field('name') }}" class="input @error('name') input-error @enderror">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="trip_type" class="label">Jenis trip</label>
                        <select id="trip_type" name="trip_type" class="input @error('trip_type') input-error @enderror">
                            @foreach (\App\Models\Package::TYPES as $value => $label)
                                <option value="{{ $value }}" @selected($field('trip_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-400">Open trip = gabung peserta lain, harga flat. Private = rombongan sendiri.</p>
                        @error('trip_type') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="schedule" class="label">Jadwal berangkat (wajib untuk open trip)</label>
                        <input id="schedule" name="schedule" value="{{ $field('schedule') }}" placeholder="mis. Setiap Sabtu & Minggu" class="input @error('schedule') input-error @enderror">
                        @error('schedule') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="summary" class="label">Ringkasan (1 kalimat)</label>
                    <input id="summary" name="summary" value="{{ $field('summary') }}" class="input @error('summary') input-error @enderror">
                    @error('summary') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-4">
                    <div>
                        <label for="duration_days" class="label">Hari</label>
                        <input id="duration_days" type="number" min="1" max="{{ $maxDays }}" name="duration_days" value="{{ $field('duration_days') }}" data-duration class="input @error('duration_days') input-error @enderror">
                        @error('duration_days') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="duration_nights" class="label">Malam</label>
                        <input id="duration_nights" type="number" min="0" name="duration_nights" value="{{ $field('duration_nights') }}" class="input @error('duration_nights') input-error @enderror">
                        @error('duration_nights') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="min_pax" class="label">Min. peserta</label>
                        <input id="min_pax" type="number" name="min_pax" value="{{ $field('min_pax') }}" class="input @error('min_pax') input-error @enderror">
                        @error('min_pax') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="max_pax" class="label">Maks. peserta</label>
                        <input id="max_pax" type="number" name="max_pax" value="{{ $field('max_pax') }}" class="input @error('max_pax') input-error @enderror">
                        @error('max_pax') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="price" class="label">Harga per orang (Rp, otomatis = tier termurah jika diisi)</label>
                        <input id="price" type="number" name="price" value="{{ $field('price') }}" class="input @error('price') input-error @enderror">
                        @error('price') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="accommodation_id" class="label">Penginapan</label>
                        <select id="accommodation_id" name="accommodation_id" class="input @error('accommodation_id') input-error @enderror">
                            <option value="">— Tanpa menginap —</option>
                            @foreach ($accommodations as $a)
                                <option value="{{ $a->id }}" @selected((string) $field('accommodation_id') === (string) $a->id)>{{ $a->name }} (Rp {{ number_format($a->price_per_night, 0, ',', '.') }}/malam)</option>
                            @endforeach
                        </select>
                        @error('accommodation_id') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="meeting_point" class="label">Titik kumpul</label>
                        <input id="meeting_point" name="meeting_point" value="{{ $field('meeting_point') }}" class="input @error('meeting_point') input-error @enderror">
                    </div>
                </div>
                <div>
                    <label for="description" class="label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="input @error('description') input-error @enderror">{{ $field('description') }}</textarea>
                    @error('description') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="includes" class="label">Sudah termasuk (1 baris = 1 item)</label>
                        <textarea id="includes" name="includes" rows="6" class="input @error('includes') input-error @enderror">{{ $field('includes') }}</textarea>
                        @error('includes') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="excludes" class="label">Belum termasuk</label>
                        <textarea id="excludes" name="excludes" rows="6" class="input @error('excludes') input-error @enderror">{{ $field('excludes') }}</textarea>
                        @error('excludes') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card space-y-4 p-6">
                    <p class="label mb-0">Foto sampul (opsional)</p>
                    <div class="relative overflow-hidden rounded-2xl">
                        <x-cover :src="$package->exists ? $package->coverUrl() : null" alt="Pakai foto destinasi pertama" class="h-44" />
                        <img id="photo-preview" class="absolute inset-0 hidden size-full object-cover" alt="">
                    </div>
                    <input type="file" name="photo" accept="image/*" data-preview="#photo-preview" class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:font-semibold file:text-brand-700">
                    @error('photo') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="card p-6">
                    <p class="label">Harga bertingkat (opsional)</p>
                    <p class="text-xs text-slate-400">Harga per orang berlaku mulai jumlah peserta tsb. Kosongkan untuk harga flat.</p>
                    @error('tier_pax.*') <p class="error-text">{{ $message }}</p> @enderror
                    @error('tier_price.*') <p class="error-text">{{ $message }}</p> @enderror
                    <div class="mt-3 space-y-2">
                        @for ($i = 0; $i < 6; $i++)
                            <div class="grid grid-cols-[80px_1fr] gap-2">
                                <input type="number" name="tier_pax[]" value="{{ $tiers[$i]['min_pax'] ?? '' }}" placeholder="≥ pax" class="input px-2 py-1.5 text-xs">
                                <input type="number" name="tier_price[]" value="{{ $tiers[$i]['price'] ?? '' }}" placeholder="Rp / orang" class="input px-2 py-1.5 text-xs">
                            </div>
                        @endfor
                    </div>
                </div>
                <div class="card space-y-3 p-6 text-sm">
                    <label class="flex items-center gap-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active)) class="size-4 accent-brand-600"> Aktif (bisa dipesan)</label>
                    <label class="flex items-center gap-2"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured)) class="size-4 accent-brand-600"> Tampilkan sebagai favorit</label>
                </div>
            </div>
        </div>

        {{-- Destinasi per hari --}}
        <div class="card p-6">
            <h3 class="font-display text-xl font-semibold text-slate-900">Destinasi & hari kunjungan</h3>
            <p class="mt-1 text-sm text-slate-500">Pilih hari ke berapa destinasi dikunjungi. Biarkan "—" untuk destinasi yang tidak termasuk.</p>
            @error('days') <p class="error-text">{{ $message }}</p> @enderror
            <input type="search" placeholder="Saring destinasi…" data-filter-list="#dest-list" class="input mt-4 max-w-sm">
            <div id="dest-list" class="mt-4 grid max-h-[28rem] gap-2 overflow-y-auto pr-1 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($destinations as $d)
                    @php($chosen = $selected[$d->id] ?? '')
                    <label data-filter-item="{{ Str::lower($d->name.' '.$d->kecamatan.' '.$d->category->name) }}" @class(['flex items-center gap-3 rounded-xl border p-2.5 text-sm', 'border-brand-400 bg-brand-50/60' => $chosen, 'border-slate-200' => ! $chosen])>
                        <select name="days[{{ $d->id }}]" class="min-h-10 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs font-semibold sm:min-h-0">
                            <option value="">—</option>
                            @for ($day = 1; $day <= $maxDays; $day++)
                                <option value="{{ $day }}" @selected((string) $chosen === (string) $day)>H{{ $day }}</option>
                            @endfor
                        </select>
                        <span class="min-w-0">
                            <span class="block truncate font-medium text-slate-800">{{ $d->name }}</span>
                            <span class="block text-xs text-slate-400">{{ $d->category->name }} · {{ $d->kecamatan }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Itinerary --}}
        <div class="card p-6">
            <h3 class="font-display text-xl font-semibold text-slate-900">Itinerary per hari</h3>
            <p class="mt-1 text-sm text-slate-500">Satu baris = satu kegiatan. Hari di luar durasi paket otomatis disembunyikan.</p>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @for ($day = 1; $day <= $maxDays; $day++)
                    <div data-day-row="{{ $day }}" class="rounded-2xl border border-slate-200 p-4">
                        <p class="text-xs font-bold tracking-widest text-brand-600 uppercase">Hari {{ $day }}</p>
                        <input name="itinerary_title[{{ $day }}]" value="{{ old('itinerary_title.'.$day, $plan[$day]['title'] ?? '') }}" placeholder="Judul hari ini" class="input mt-2">
                        <textarea name="itinerary_activities[{{ $day }}]" rows="4" placeholder="Kegiatan…" class="input mt-2">{{ old('itinerary_activities.'.$day, implode("\n", $plan[$day]['activities'] ?? [])) }}</textarea>
                    </div>
                @endfor
            </div>
        </div>

        @include('partials.form-actions', ['back' => route('admin.packages.index'), 'label' => 'Simpan paket'])
    </form>

    @if ($package->exists)
        @include('admin.packages.partials.mitra-pelaksana')
    @else
        <p class="card mx-auto mt-6 max-w-6xl p-5 text-sm text-slate-500">Simpan paket dulu, lalu atur mitra pelaksana (kendaraan, guide, penginapan) di halaman edit paket.</p>
    @endif
@endsection
