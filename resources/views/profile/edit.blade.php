@extends('layouts.panel')

@section('title', 'Profil Saya')

@section('content')
    <div class="mx-auto grid max-w-5xl gap-6 lg:grid-cols-[1fr_360px]">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card space-y-5 p-6" novalidate>
            @csrf @method('PUT')
            <h2 class="page-title">Profil</h2>
            <div class="flex items-center gap-4">
                <div class="relative">
                    @include('partials.avatar', ['user' => $user, 'size' => 'size-20 text-xl'])
                    <img id="avatar-preview" class="absolute inset-0 hidden size-20 rounded-full object-cover" alt="">
                </div>
                <div class="text-sm">
                    <input type="file" name="avatar" accept="image/*" data-preview="#avatar-preview" class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:font-semibold file:text-brand-700">
                    <p class="mt-1 text-xs text-slate-400">JPG/PNG, maks 1 MB.</p>
                    @if ($user->avatar)
                        <label class="mt-2 flex items-center gap-2 text-xs text-slate-500"><input type="checkbox" name="remove_avatar" value="1" class="accent-brand-600"> Hapus foto</label>
                    @endif
                    @error('avatar') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="name" class="label">Nama</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" class="input @error('name') input-error @enderror">
                @error('name') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input @error('email') input-error @enderror">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="label">No. HP / WhatsApp</label>
                    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="input @error('phone') input-error @enderror">
                    @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex justify-end"><button class="btn btn-primary">Simpan profil</button></div>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="card space-y-5 self-start p-6" novalidate>
            @csrf @method('PUT')
            <h2 class="page-title">Ganti password</h2>
            @foreach (['current_password' => 'Password lama', 'password' => 'Password baru', 'password_confirmation' => 'Ulangi password baru'] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="label">{{ $label }}</label>
                    <input id="{{ $field }}" type="password" name="{{ $field }}" class="input @error($field) input-error @enderror">
                    @error($field) <p class="error-text">{{ $message }}</p> @enderror
                </div>
            @endforeach
            <button class="btn btn-dark w-full">Ganti password</button>
        </form>
    </div>
@endsection
