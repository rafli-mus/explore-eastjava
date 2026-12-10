<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · {{ config('wisata.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|outfit:500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100/70 font-sans text-slate-800 antialiased selection:bg-sun selection:text-brand-950">
@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $isMitra = $user->isMitra();

    // [route, pola route aktif, label, ikon (path SVG), badge]
    $groups = $isMitra ? [
        'Mitra' => [
            ['mitra.dashboard', 'mitra.dashboard', 'Dashboard', 'M3 12 12 4l9 8M5 10v10h5v-6h4v6h5V10', null],
            ['mitra.tasks.index', 'mitra.tasks.*', 'Tugas Saya', 'M9 5h10M9 12h10M9 19h10M4 5h.01M4 12h.01M4 19h.01', $badges['tasks'] ?? 0],
            ['mitra.profile', 'mitra.profile', 'Profil Usaha', 'M3 20V8l9-5 9 5v12M9 20v-6h6v6', null],
        ],
    ] : ($isAdmin ? [
        'Utama' => [
            ['dashboard', 'dashboard', 'Dashboard', 'M3 12 12 4l9 8M5 10v10h5v-6h4v6h5V10', null],
        ],
        'Transaksi' => [
            ['orders.index', 'orders.*', 'Semua Pesanan', 'M8 3v4m8-4v4M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z', null],
            ['admin.payments.index', 'admin.payments.*', 'Verifikasi Bayar', 'M3 7h18v10H3zM3 10h18M7 14h3', $badges['payments'] ?? 0],
        ],
        'Master Data' => [
            ['admin.packages.index', 'admin.packages.*', 'Paket Wisata', 'M4 7h16v12H4zM9 7V5h6v2M4 12h16', null],
            ['admin.destinations.index', 'admin.destinations.*', 'Destinasi', 'M12 21s-7-6.3-7-11a7 7 0 1 1 14 0c0 4.7-7 11-7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z', null],
            ['admin.categories.index', 'admin.categories.*', 'Kategori', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z', null],
            ['admin.accommodations.index', 'admin.accommodations.*', 'Penginapan', 'M3 20V8l9-5 9 5v12M9 20v-6h6v6', null],
            ['admin.addons.index', 'admin.addons.*', 'Add-on', 'M12 5v14M5 12h14', null],
            ['admin.partners.index', 'admin.partners.*', 'Mitra', 'M17 20h5v-2a3 3 0 0 0-5.4-1.8M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.8M7 20H2v-2a3 3 0 0 1 5.4-1.8M7 20v-2c0-.7.1-1.3.4-1.8m0 0a5 5 0 0 1 9.2 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z', $badges['tasks_issue'] ?? 0],
            ['admin.users.index', 'admin.users.*', 'Pengguna', 'M16 19v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1M9 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm13 9v-1a4 4 0 0 0-3-3.9M16 4.1a3 3 0 0 1 0 5.8', null],
        ],
        'Laporan' => [
            ['admin.reports.index', 'admin.reports.*', 'Pendapatan', 'M4 19V5m0 14h16M8 15l3-4 3 2 5-6', null],
            ['admin.reviews.index', 'admin.reviews.*', 'Ulasan', 'M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4l-5.2 2.7 1-5.8L3.5 9.2l5.9-.9z', null],
        ],
        'Konten' => [
            ['admin.articles.index', 'admin.articles.*', 'Artikel', 'M5 4h14v16H5zM8 8h8M8 12h8M8 16h5', null],
            ['admin.messages.index', 'admin.messages.*', 'Pesan Masuk', 'M4 6h16v12H4zM4 7l8 6 8-6', $badges['messages'] ?? 0],
        ],
    ] : [
        'Menu' => [
            ['dashboard', 'dashboard', 'Dashboard', 'M3 12 12 4l9 8M5 10v10h5v-6h4v6h5V10', null],
            ['orders.index', 'orders.*', 'Pesanan Saya', 'M8 3v4m8-4v4M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z', $badges['unpaid'] ?? 0],
            ['paket.index', 'paket.*', 'Cari Paket', 'M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14Zm10 3-4.35-4.35', null],
            ['destinasi.index', 'destinasi.*', 'Jelajah Destinasi', 'M12 21s-7-6.3-7-11a7 7 0 1 1 14 0c0 4.7-7 11-7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z', null],
        ],
        'Akun' => [
            ['profile.edit', 'profile.*', 'Profil Saya', 'M20 21v-1a5 5 0 0 0-5-5H9a5 5 0 0 0-5 5v1M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z', null],
        ],
    ]);
    $peran = $isAdmin ? 'Administrator' : ($isMitra ? 'Mitra '.($user->partner?->typeLabel() ?? '') : 'Wisatawan');
@endphp

<div class="flex min-h-screen">
    {{-- ================= Sidebar ================= --}}
    <aside id="sidebar" class="no-print fixed inset-y-0 left-0 z-50 hidden w-72 overflow-y-auto bg-brand-950 lg:block">
        <div class="bg-ocean absolute inset-0 opacity-50"></div>
        <div class="relative flex min-h-full flex-col p-4">
            <div class="flex items-center justify-between px-2 pt-2">
                <a href="{{ route('home') }}" aria-label="Beranda {{ config('wisata.name') }}">
                    @include('partials.brand', ['light' => true, 'size' => 'h-7'])
                </a>
                <button type="button" data-toggle="#sidebar" class="rounded-lg p-1.5 text-brand-100 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <div class="mt-6 flex items-center gap-3 rounded-2xl bg-white/[0.06] p-3 ring-1 ring-white/10">
                @include('partials.avatar', ['user' => $user, 'size' => 'size-10'])
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                    <p class="text-xs text-brand-100/60">{{ $peran }}</p>
                </div>
            </div>

            <nav class="mt-2 flex-1">
                @foreach ($groups as $title => $items)
                    <p class="nav-group">{{ $title }}</p>
                    <div class="space-y-1">
                        @foreach ($items as [$route, $active, $label, $icon, $badge])
                            <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($active) ? 'nav-link-active' : '' }}">
                                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                                <span class="flex-1">{{ $label }}</span>
                                @if ($badge)
                                    <span class="grid h-5 min-w-5 place-items-center rounded-full bg-sun px-1.5 text-xs font-bold text-brand-950">{{ $badge }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            @unless ($isAdmin || $isMitra)
                <div class="mt-6 rounded-2xl bg-sun p-4 text-brand-950">
                    <p class="font-display text-lg font-semibold">Liburan berikutnya?</p>
                    <p class="mt-1 text-xs text-brand-900/75">Dari blue fire Ijen sampai sunrise Bromo, pilih paketnya.</p>
                    <a href="{{ route('paket.index') }}" class="btn btn-dark btn-sm mt-3 w-full">+ Pesan Paket</a>
                </div>
            @endunless

            <a href="{{ route('home') }}" class="nav-link mt-4">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M14 4h6v6m0-6L10 14M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>
                Lihat Website
            </a>
        </div>
    </aside>

    {{-- ================= Konten ================= --}}
    <div class="flex min-w-0 flex-1 flex-col lg:pl-72">
        <header class="no-print sticky top-0 z-40 flex h-16 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/85 px-4 backdrop-blur-xl sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" data-toggle="#sidebar" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="min-w-0">
                    <p class="truncate text-xs text-slate-400">{{ $isAdmin ? 'Panel Admin' : ($isMitra ? 'Panel Mitra' : 'Area Wisatawan') }}</p>
                    <h1 class="truncate text-sm font-semibold text-slate-900">@yield('title', 'Dashboard')</h1>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="hidden text-sm text-slate-500 md:block">{{ now()->translatedFormat('l, j F Y') }}</span>

                @if ($isAdmin && ($badges['payments'] ?? 0) > 0)
                    <a href="{{ route('admin.payments.index') }}" class="relative rounded-full p-2.5 text-slate-500 hover:bg-slate-100" aria-label="Pembayaran menunggu verifikasi" title="{{ $badges['payments'] }} pembayaran menunggu verifikasi">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4-5.7V5a2 2 0 1 0-4 0v.3A6 6 0 0 0 6 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"/></svg>
                        <span class="absolute top-1 right-1 size-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                    </a>
                @endif

                <div class="relative">
                    <button type="button" data-toggle="#panel-user-menu" class="flex items-center gap-2 rounded-full p-1 transition hover:bg-slate-100">
                        @include('partials.avatar', ['user' => $user, 'size' => 'size-9'])
                        <svg class="mr-1 hidden size-4 text-slate-400 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="panel-user-menu" data-dropdown class="absolute right-0 mt-2 hidden w-60 animate-toast rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10">
                        <div class="border-b border-slate-100 px-3 pt-1 pb-3">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="mt-1 block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Profil & password</a>
                        <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Lihat website</a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-100 pt-1">
                            @csrf
                            <button class="w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        @include('partials.flash')

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
