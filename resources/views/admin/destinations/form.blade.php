@extends('layouts.panel')

@section('title', $destination->exists ? 'Edit Destinasi' : 'Tambah Destinasi')

@section('content')
    <form method="POST" action="{{ $destination->exists ? route('admin.destinations.update', $destination) : route('admin.destinations.store') }}" enctype="multipart/form-data"
          class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1fr_340px]" novalidate>
        @csrf
        @if ($destination->exists) @method('PUT') @endif

        <div class="card space-y-5 p-6">
            <h2 class="page-title">{{ $destination->exists ? 'Edit '.$destination->name : 'Tambah Destinasi' }}</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="label">Nama destinasi</label>
                    <input id="name" name="name" value="{{ old('name', $destination->name) }}" class="input @error('name') input-error @enderror">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category_id" class="label">Kategori</label>
                    <select id="category_id" name="category_id" class="input @error('category_id') input-error @enderror">
                        <option value="">— Pilih —</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected((string) old('category_id', $destination->category_id) === (string) $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ticket_price" class="label">Harga tiket (Rp, 0 = gratis)</label>
                    <input id="ticket_price" type="number" min="0" name="ticket_price" value="{{ old('ticket_price', $destination->ticket_price ?? 0) }}" class="input @error('ticket_price') input-error @enderror">
                    @error('ticket_price') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kecamatan" class="label">Kecamatan</label>
                    <input id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $destination->kecamatan) }}" class="input @error('kecamatan') input-error @enderror">
                    @error('kecamatan') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kabupaten" class="label">Kabupaten</label>
                    <input id="kabupaten" name="kabupaten" value="{{ old('kabupaten', $destination->kabupaten) }}" class="input @error('kabupaten') input-error @enderror">
                    @error('kabupaten') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="opening_hours" class="label">Jam buka</label>
                    <input id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $destination->opening_hours) }}" placeholder="mis. 01.00–12.00 WIB" class="input @error('opening_hours') input-error @enderror">
                    @error('opening_hours') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="latitude" class="label">Latitude</label>
                    <input id="latitude" name="latitude" value="{{ old('latitude', $destination->latitude) }}" placeholder="-8.058" class="input @error('latitude') input-error @enderror">
                    @error('latitude') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="longitude" class="label">Longitude</label>
                    <input id="longitude" name="longitude" value="{{ old('longitude', $destination->longitude) }}" placeholder="114.242" class="input @error('longitude') input-error @enderror">
                    @error('longitude') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="label">Deskripsi</label>
                    <textarea id="description" name="description" rows="6" class="input @error('description') input-error @enderror">{{ old('description', $destination->description) }}</textarea>
                    @error('description') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-4 p-6">
                <p class="label mb-0">Foto</p>
                <div class="relative overflow-hidden rounded-2xl">
                    <x-cover :src="$destination->photoUrl()" :alt="$destination->name ?: 'Belum ada foto'" :seed="$destination->category?->name" class="h-44" />
                    <img id="photo-preview" class="absolute inset-0 hidden size-full object-cover" alt="">
                </div>
                <input type="file" name="photo" accept="image/*" data-preview="#photo-preview" class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:font-semibold file:text-brand-700">
                @error('photo') <p class="error-text">{{ $message }}</p> @enderror
                <div class="hidden">
                    <label for="photo_credit" class="label">Kredit foto</label>
                    <input id="photo_credit" name="photo_credit" value="{{ old('photo_credit', $destination->photo_credit) }}" placeholder="Nama fotografer (lisensi)" class="input">
                    @error('photo_credit') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="card space-y-3 p-6 text-sm">
                @foreach (['is_active' => 'Aktif (tampil di website)', 'is_hidden_gem' => 'Hidden gem (wisata kecil/tersembunyi)', 'is_addon' => 'Di luar Banyuwangi (hanya via add-on)'] as $flag => $label)
                    <label class="flex items-center gap-2"><input type="hidden" name="{{ $flag }}" value="0"><input type="checkbox" name="{{ $flag }}" value="1" @checked(old($flag, $destination->$flag)) class="size-4 accent-brand-600"> {{ $label }}</label>
                @endforeach
            </div>
            @include('partials.form-actions', ['back' => route('admin.destinations.index')])
        </div>
    </form>
@endsection
