@extends('layouts.panel')

@section('title', $vehicle->exists ? 'Edit Armada' : 'Tambah Armada')

@section('content')
    <form method="POST" action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}" enctype="multipart/form-data" class="card mx-auto max-w-3xl space-y-5 p-6" novalidate>
        @csrf
        @if ($vehicle->exists) @method('PUT') @endif
        <h2 class="page-title">{{ $vehicle->exists ? 'Edit '.$vehicle->name : 'Tambah Armada' }}</h2>
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="name" class="label">Nama armada</label>
                <input id="name" name="name" value="{{ old('name', $vehicle->name) }}" class="input @error('name') input-error @enderror">
                @error('name') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="type" class="label">Tipe</label>
                <select id="type" name="type" class="input @error('type') input-error @enderror">
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $vehicle->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="capacity" class="label">Kapasitas penumpang</label>
                <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $vehicle->capacity) }}" class="input @error('capacity') input-error @enderror">
                @error('capacity') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="price_per_day" class="label">Harga per hari (Rp)</label>
                <input id="price_per_day" type="number" name="price_per_day" value="{{ old('price_per_day', $vehicle->price_per_day) }}" class="input @error('price_per_day') input-error @enderror">
                @error('price_per_day') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Foto</label>
                <input type="file" name="photo" accept="image/*" class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:font-semibold file:text-brand-700">
                @error('photo') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="input @error('description') input-error @enderror">{{ old('description', $vehicle->description) }}</textarea>
                @error('description') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $vehicle->is_active)) class="size-4 accent-brand-600"> Aktif</label>
        @include('partials.form-actions', ['back' => route('admin.vehicles.index')])
    </form>
@endsection
