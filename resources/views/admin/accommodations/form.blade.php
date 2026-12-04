@extends('layouts.panel')

@section('title', $accommodation->exists ? 'Edit Penginapan' : 'Tambah Penginapan')

@section('content')
    <form method="POST" action="{{ $accommodation->exists ? route('admin.accommodations.update', $accommodation) : route('admin.accommodations.store') }}" enctype="multipart/form-data"
          class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1fr_340px]" novalidate>
        @csrf
        @if ($accommodation->exists) @method('PUT') @endif

        <div class="card space-y-5 p-6">
            <h2 class="page-title">{{ $accommodation->exists ? 'Edit '.$accommodation->name : 'Tambah Penginapan' }}</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="label">Nama penginapan</label>
                    <input id="name" name="name" value="{{ old('name', $accommodation->name) }}" class="input @error('name') input-error @enderror">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="type" class="label">Tipe</label>
                    <select id="type" name="type" class="input @error('type') input-error @enderror">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $accommodation->type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="stars" class="label">Bintang (opsional)</label>
                    <select id="stars" name="stars" class="input @error('stars') input-error @enderror">
                        <option value="">—</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" @selected((string) old('stars', $accommodation->stars) === (string) $i)>{{ $i }} ★</option>
                        @endfor
                    </select>
                    @error('stars') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kecamatan" class="label">Kecamatan</label>
                    <input id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $accommodation->kecamatan) }}" class="input @error('kecamatan') input-error @enderror">
                    @error('kecamatan') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kabupaten" class="label">Kabupaten</label>
                    <input id="kabupaten" name="kabupaten" value="{{ old('kabupaten', $accommodation->kabupaten) }}" class="input @error('kabupaten') input-error @enderror">
                    @error('kabupaten') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="price_per_night" class="label">Harga per malam (Rp)</label>
                    <input id="price_per_night" type="number" name="price_per_night" value="{{ old('price_per_night', $accommodation->price_per_night) }}" class="input @error('price_per_night') input-error @enderror">
                    @error('price_per_night') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="facilities" class="label">Fasilitas (pisahkan koma)</label>
                    <input id="facilities" name="facilities" value="{{ old('facilities', $accommodation->facilities) }}" placeholder="Wi-Fi, Sarapan, AC" class="input @error('facilities') input-error @enderror">
                    @error('facilities') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="input @error('description') input-error @enderror">{{ old('description', $accommodation->description) }}</textarea>
                    @error('description') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-4 p-6">
                <p class="label mb-0">Foto</p>
                <div class="relative overflow-hidden rounded-2xl">
                    <x-cover :src="$accommodation->photoUrl()" :alt="$accommodation->name ?: 'Belum ada foto'" class="h-44" />
                    <img id="photo-preview" class="absolute inset-0 hidden size-full object-cover" alt="">
                </div>
                <input type="file" name="photo" accept="image/*" data-preview="#photo-preview" class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:font-semibold file:text-brand-700">
                @error('photo') <p class="error-text">{{ $message }}</p> @enderror
                <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $accommodation->is_active)) class="size-4 accent-brand-600"> Aktif</label>
            </div>
            @include('partials.form-actions', ['back' => route('admin.accommodations.index')])
        </div>
    </form>
@endsection
