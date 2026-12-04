<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Paket wisata Banyuwangi: Kawah Ijen, Pulau Merah, Teluk Hijau, Alas Purwo, Baluran, sampai wisata tersembunyi. Bisa tambah ekstensi Bromo.">
    <title>@yield('title', 'Paket Wisata Banyuwangi') · {{ config('wisata.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|outfit:500,600,700,800&display=swap" rel="stylesheet">
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sand font-sans text-slate-800 antialiased selection:bg-sun selection:text-brand-950">
@php
    // Navbar transparan di atas foto hero (dipakai halaman yang punya @section('hero')).
    $overlay = View::hasSection('overlay_nav');
    $links = [
        ['route' => 'home', 'active' => 'home', 'label' => 'Beranda'],
        ['route' => 'destinasi.index', 'active' => 'destinasi.*', 'label' => 'Destinasi'],
        ['route' => 'paket.index', 'active' => 'paket.*', 'label' => 'Paket Wisata'],
        ['route' => 'sewa.index', 'active' => 'sewa.*', 'label' => 'Sewa Mobil'],
        ['route' => 'artikel.index', 'active' => 'artikel.*', 'label' => 'Artikel'],
        ['route' => 'kontak', 'active' => 'kontak', 'label' => 'Kontak'],
    ];
    $more = [
        ['route' => 'penginapan.index', 'label' => 'Penginapan Mitra'],
        ['route' => 'galeri', 'label' => 'Galeri Foto'],
    ];
    $wa = 'https://wa.me/'.config('wisata.whatsapp').'?text='.rawurlencode('Halo '.config('wisata.name').', saya mau tanya paket wisata.');
@endphp

    {{-- ================= Navbar ================= --}}
    <header data-navbar @class([
        'no-print top-0 z-40 w-full transition duration-300',
        'fixed text-white' => $overlay,
        'sticky border-b border-slate-200/70 bg-sand/85 text-slate-800 backdrop-blur-xl' => ! $overlay,
    ])>
        <nav class="container-site flex h-[4.5rem] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                @include('partials.logo')
                <span class="leading-none">
                    <span class="block font-display text-xl font-semibold tracking-tight">{{ config('wisata.name') }}</span>
                    <span class="block text-[10px] font-semibold tracking-[0.25em] uppercase opacity-60">Banyuwangi · Bromo</span>
                </span>
            </a>

            <div class="hidden items-center gap-0.5 xl:flex">
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}" @class([
                        'rounded-full px-4 py-2 text-sm font-semibold transition',
                        'bg-white/15 backdrop-blur' => $overlay && request()->routeIs($link['active']),
                        'hover:bg-white/10' => $overlay && ! request()->routeIs($link['active']),
                        'bg-brand-600 text-white' => ! $overlay && request()->routeIs($link['active']),
                        'text-slate-600 hover:bg-brand-50 hover:text-brand-800' => ! $overlay && ! request()->routeIs($link['active']),
                    ])>{{ $link['label'] }}</a>
                @endforeach
                <div class="relative">
                    <button type="button" data-toggle="#more-menu" class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $overlay ? 'hover:bg-white/10' : 'text-slate-600 hover:bg-brand-50' }}">Lainnya ▾</button>
                    <div id="more-menu" data-dropdown class="absolute right-0 mt-2 hidden w-52 animate-toast rounded-2xl border border-slate-200 bg-white p-2 text-slate-700 shadow-xl">
                        @foreach ($more as $item)
                            <a href="{{ route($item['route']) }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="hidden items-center gap-2 xl:flex">
                @auth
                    <div class="relative">
                        <button type="button" data-toggle="#user-menu" @class(['flex items-center gap-2 rounded-full py-1 pr-3 pl-1 text-sm font-semibold transition', 'bg-white/15 backdrop-blur hover:bg-white/25' => $overlay, 'border border-slate-200 bg-white hover:border-slate-300' => ! $overlay])>
                            @include('partials.avatar', ['user' => auth()->user(), 'size' => 'size-8'])
                            <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                            <svg class="size-4 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div id="user-menu" data-dropdown class="absolute right-0 mt-2 hidden w-56 animate-toast rounded-2xl border border-slate-200 bg-white p-2 text-slate-700 shadow-xl shadow-slate-900/10">
                            <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">Dashboard</a>
                            <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">{{ auth()->user()->isAdmin() ? 'Semua Pesanan' : 'Pesanan Saya' }}</a>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">Profil</a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-100 pt-1">
                                @csrf
                                <button class="w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" @class(['btn rounded-full', 'hover:bg-white/10' => $overlay, 'text-slate-700 hover:bg-slate-100' => ! $overlay])>Masuk</a>
                    <a href="{{ route('paket.index') }}" class="btn btn-sun rounded-full">Pesan Trip</a>
                @endauth
            </div>

            <button type="button" data-toggle="#mobile-menu" class="rounded-lg p-2 xl:hidden" aria-label="Buka menu">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </nav>

        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white text-slate-700 xl:hidden">
            <div class="container-site flex flex-col gap-1 py-3">
                @foreach (array_merge($links, $more) as $link)
                    <a href="{{ route($link['route']) }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold hover:bg-slate-100">{{ $link['label'] }}</a>
                @endforeach
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-2">Dashboard</a>
                @else
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    @include('partials.flash')

    <main class="pb-20">
        @yield('content')
    </main>

    {{-- ================= Footer ================= --}}
    <footer class="no-print relative overflow-hidden bg-ocean text-white/70">
        <div class="container-site relative grid gap-10 py-16 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1.2fr]">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white">
                    @include('partials.logo')
                    <span class="font-display text-2xl font-semibold">{{ config('wisata.name') }}</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed">{{ config('wisata.tagline') }}. Open trip, private trip, sewa mobil, dan penginapan, semuanya dari satu tempat.</p>
                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach (config('wisata.social') as $name => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-white/20">{{ $name }}</a>
                    @endforeach
                </div>
            </div>
            <div class="text-sm">
                <p class="font-display text-lg font-semibold text-white">Jelajahi</p>
                <ul class="mt-4 space-y-2.5">
                    <li><a href="{{ route('paket.index', ['tipe' => 'open']) }}" class="hover:text-sun">Open Trip</a></li>
                    <li><a href="{{ route('paket.index', ['tipe' => 'private']) }}" class="hover:text-sun">Private Trip</a></li>
                    <li><a href="{{ route('destinasi.index') }}" class="hover:text-sun">Destinasi & Peta</a></li>
                    <li><a href="{{ route('destinasi.index', ['jenis' => 'tersembunyi']) }}" class="hover:text-sun">Hidden Gems</a></li>
                    <li><a href="{{ route('galeri') }}" class="hover:text-sun">Galeri Foto</a></li>
                </ul>
            </div>
            <div class="text-sm">
                <p class="font-display text-lg font-semibold text-white">Layanan</p>
                <ul class="mt-4 space-y-2.5">
                    <li><a href="{{ route('sewa.index') }}" class="hover:text-sun">Sewa Mobil + Driver</a></li>
                    <li><a href="{{ route('kontak', ['keperluan' => 'custom']) }}" class="hover:text-sun">Trip Custom & Rombongan</a></li>
                    <li><a href="{{ route('penginapan.index') }}" class="hover:text-sun">Penginapan Mitra</a></li>
                    <li><a href="{{ route('artikel.index') }}" class="hover:text-sun">Tips & Artikel</a></li>
                    <li><a href="{{ route('kontak') }}#faq" class="hover:text-sun">FAQ</a></li>
                </ul>
            </div>
            <div class="text-sm">
                <p class="font-display text-lg font-semibold text-white">Hubungi Kami</p>
                <ul class="mt-4 space-y-2.5">
                    <li>{{ config('wisata.address') }}</li>
                    <li><a href="{{ $wa }}" target="_blank" rel="noopener" class="hover:text-sun">WhatsApp {{ config('wisata.phone') }}</a></li>
                    <li>{{ config('wisata.email') }}</li>
                </ul>
                <dl class="mt-5 space-y-1 text-xs">
                    @foreach (config('wisata.hours') as $day => $time)
                        <div class="flex justify-between gap-3"><dt>{{ $day }}</dt><dd class="text-white">{{ $time }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
        <div class="relative border-t border-white/10">
            <div class="container-site flex flex-wrap items-center justify-between gap-2 py-5 text-xs">
                <span>© {{ date('Y') }} {{ config('wisata.name') }}. Harga yang tercantum adalah estimasi.</span>
                <span>Project UAS Pemrograman Web Lanjut</span>
            </div>
        </div>
    </footer>

    {{-- Tombol kembali ke atas --}}
    <button type="button" data-back-to-top class="no-print fixed right-5 bottom-24 z-40 grid size-12 translate-y-4 place-items-center rounded-full bg-white text-brand-700 opacity-0 shadow-lg ring-1 ring-slate-200 transition hover:bg-brand-50 pointer-events-none" aria-label="Kembali ke atas">
        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="m6 15 6-6 6 6"/></svg>
    </button>

    {{-- Tombol WhatsApp melayang --}}
    <a href="{{ $wa }}" target="_blank" rel="noopener" class="no-print fixed right-5 bottom-5 z-40 flex items-center gap-2 rounded-full bg-[#25D366] py-3 pr-5 pl-3 text-sm font-semibold text-white shadow-xl shadow-black/20 transition hover:scale-105" aria-label="Chat WhatsApp">
        <svg class="size-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2.1 1-2.4c.3-.3.6-.3.8-.3h.6c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.3 0 .5l-.3.5-.4.4c-.1.1-.3.3-.1.6.2.3.7 1.2 1.6 2 1.1 1 2 1.3 2.3 1.4.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l2 .9c.3.1.5.2.5.3.1.2.1.7-.2 1.3Z"/></svg>
        Chat Admin
    </a>

    @stack('scripts')
</body>
</html>
