@extends('layouts.panel')

@section('title', $article->exists ? 'Edit Artikel' : 'Tulis Artikel')

@section('content')
    <form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data"
          class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1fr_320px]" novalidate>
        @csrf
        @if ($article->exists) @method('PUT') @endif

        <div class="card space-y-5 p-6">
            <h2 class="page-title">{{ $article->exists ? 'Edit Artikel' : 'Tulis Artikel' }}</h2>
            <div>
                <label for="title" class="label">Judul</label>
                <input id="title" name="title" value="{{ old('title', $article->title) }}" class="input @error('title') input-error @enderror">
                @error('title') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="excerpt" class="label">Ringkasan</label>
                <textarea id="excerpt" name="excerpt" rows="2" class="input @error('excerpt') input-error @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
                @error('excerpt') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="body" class="label">Isi artikel (pisahkan paragraf dengan baris kosong)</label>
                <textarea id="body" name="body" rows="16" class="input @error('body') input-error @enderror">{{ old('body', $article->body) }}</textarea>
                @error('body') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-4 p-6">
                <div>
                    <label for="destination_id" class="label">Destinasi terkait</label>
                    <select id="destination_id" name="destination_id" class="input">
                        <option value="">— Tidak ada —</option>
                        @foreach ($destinations as $d)
                            <option value="{{ $d->id }}" @selected((string) old('destination_id', $article->destination_id) === (string) $d->id)>{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @error('destination_id') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="published_at" class="label">Tanggal terbit</label>
                    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="input @error('published_at') input-error @enderror">
                    @error('published_at') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="draft" value="1" @checked(old('draft', $article->exists && ! $article->published_at)) class="size-4 accent-brand-600"> Simpan sebagai draf</label>
                <div>
                    <p class="label">Gambar sampul</p>
                    <input type="file" name="cover" accept="image/*" class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:font-semibold file:text-brand-700">
                    <p class="mt-1 text-xs text-slate-400">Kosongkan untuk memakai foto destinasi terkait.</p>
                    @error('cover') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
            @include('partials.form-actions', ['back' => route('admin.articles.index')])
        </div>
    </form>
@endsection
