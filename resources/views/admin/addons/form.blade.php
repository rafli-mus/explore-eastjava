@extends('layouts.panel')

@section('title', $addon->exists ? 'Edit Add-on' : 'Tambah Add-on')

@section('content')
    <form method="POST" action="{{ $addon->exists ? route('admin.addons.update', $addon) : route('admin.addons.store') }}" class="card mx-auto max-w-2xl space-y-5 p-6" novalidate>
        @csrf
        @if ($addon->exists) @method('PUT') @endif
        <h2 class="page-title">{{ $addon->exists ? 'Edit Add-on' : 'Tambah Add-on' }}</h2>
        <div>
            <label for="name" class="label">Nama layanan</label>
            <input id="name" name="name" value="{{ old('name', $addon->name) }}" class="input @error('name') input-error @enderror">
            @error('name') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="description" class="label">Deskripsi singkat</label>
            <input id="description" name="description" value="{{ old('description', $addon->description) }}" class="input @error('description') input-error @enderror">
            @error('description') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="price" class="label">Harga (Rp)</label>
                <input id="price" type="number" name="price" value="{{ old('price', $addon->price) }}" min="0" class="input @error('price') input-error @enderror">
                @error('price') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="unit" class="label">Satuan</label>
                <select id="unit" name="unit" class="input @error('unit') input-error @enderror">
                    <option value="orang" @selected(old('unit', $addon->unit) === 'orang')>Per orang (dikali jumlah peserta)</option>
                    <option value="grup" @selected(old('unit', $addon->unit) === 'grup')>Per grup (sekali bayar)</option>
                </select>
                @error('unit') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="destination_id" class="label">Destinasi terkait (opsional)</label>
            <select id="destination_id" name="destination_id" class="input @error('destination_id') input-error @enderror">
                <option value="">— Tidak ada —</option>
                @foreach ($destinations as $d)
                    <option value="{{ $d->id }}" @selected((string) old('destination_id', $addon->destination_id) === (string) $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
            @error('destination_id') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $addon->is_active)) class="size-4 accent-brand-600"> Aktif (bisa dipilih wisatawan)</label>
        @include('partials.form-actions', ['back' => route('admin.addons.index')])
    </form>
@endsection
