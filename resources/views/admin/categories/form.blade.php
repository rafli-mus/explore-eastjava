@extends('layouts.panel')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="card mx-auto max-w-2xl space-y-5 p-6" novalidate>
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <h2 class="page-title">{{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>
        <div>
            <label for="name" class="label">Nama kategori</label>
            <input id="name" name="name" value="{{ old('name', $category->name) }}" class="input @error('name') input-error @enderror">
            @error('name') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="description" class="label">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="input @error('description') input-error @enderror">{{ old('description', $category->description) }}</textarea>
            @error('description') <p class="error-text">{{ $message }}</p> @enderror
        </div>
        @include('partials.form-actions', ['back' => route('admin.categories.index')])
    </form>
@endsection
