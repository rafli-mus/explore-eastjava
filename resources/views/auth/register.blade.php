@extends('layouts.site')

@section('title', 'Daftar')

@section('content')
    <section class="container-site py-10 lg:py-14">
        <div class="card mx-auto grid max-w-5xl overflow-hidden rounded-3xl lg:grid-cols-2 lg:min-h-[640px]">
            @include('auth._aside', ['headline' => 'Satu akun,<br><span class="text-sun">seluruh Jawa Timur.</span>'])

            <div class="p-8 sm:p-12">
                <h1 class="page-title text-3xl">Buat akun</h1>
                <p class="mt-2 text-sm text-slate-500">Gratis. Cukup sekali daftar untuk memesan trip kapan saja.</p>

                <form method="POST" action="{{ route('register.submit') }}" class="mt-8 space-y-5" novalidate>
                    @csrf
                    <div>
                        <label for="name" class="label">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" class="input @error('name') input-error @enderror">
                        @error('name') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="email" class="label">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" class="input @error('email') input-error @enderror">
                            @error('email') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="label">No. HP / WhatsApp</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xxxxxxxxxx" class="input @error('phone') input-error @enderror">
                            @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="label">Password</label>
                            <input id="password" type="password" name="password" autocomplete="new-password" class="input @error('password') input-error @enderror">
                            @error('password') <p class="error-text">{{ $message }}</p> @else <p class="mt-1 text-xs text-slate-400">Minimal 8 karakter.</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Ulangi password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="input">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-full">Daftar sekarang</button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">Masuk</a>
                </p>
            </div>
        </div>
    </section>
@endsection
