@extends('layouts.site')

@section('title', 'Masuk')

@section('content')
    <section class="container-site py-10 lg:py-14">
        <div class="card mx-auto grid max-w-5xl overflow-hidden rounded-3xl lg:grid-cols-2 lg:min-h-[640px]">
            @include('auth._aside', ['headline' => 'Selamat datang<br>kembali, <span class="text-sun">penjelajah.</span>'])

            <div class="p-8 sm:p-12">
                <h1 class="page-title text-3xl">Masuk</h1>
                <p class="mt-2 text-sm text-slate-500">Masuk untuk memesan paket wisata dan melihat perjalananmu.</p>

                <form method="POST" action="{{ route('login.submit') }}" class="mt-8 space-y-5" novalidate>
                    @csrf
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" autofocus autocomplete="email" placeholder="nama@email.com"
                               class="input @error('email') input-error @enderror">
                        @error('email') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="label">Password</label>
                        <input id="password" type="password" name="password" autocomplete="current-password" placeholder="••••••••"
                               class="input @error('password') input-error @enderror">
                        @error('password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 accent-brand-600"> Ingat saya
                    </label>
                    <button type="submit" class="btn btn-primary btn-lg w-full">Masuk</button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:underline">Daftar gratis</a>
                </p>

                <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 text-xs text-slate-500">
                    <p class="font-semibold text-slate-700">Akun demo · password: <code class="rounded bg-white px-1.5 py-0.5">password</code></p>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <span><span class="chip bg-brand-100 text-brand-800">Admin</span> admin@eastjava.test</span>
                        <span><span class="chip bg-sky-100 text-sky-800">Wisatawan</span> budi@eastjava.test</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
