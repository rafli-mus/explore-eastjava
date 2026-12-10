@extends('layouts.panel')

@section('title', 'Profil Usaha')

@section('content')
    <div class="card max-w-2xl p-5 sm:p-6">
        <h2 class="font-display text-xl font-semibold text-slate-900">{{ $partner->name }}</h2>
        <p class="text-sm text-slate-500">Mitra {{ $partner->typeLabel() }} · {{ $partner->kabupaten }}</p>

        <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">Telepon</dt><dd class="font-semibold text-slate-900">{{ $partner->phone }}</dd></div>
            <div><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-900">{{ $partner->email ?? '-' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Alamat</dt><dd class="font-semibold text-slate-900">{{ $partner->address ?? '-' }}</dd></div>
            @if ($partner->vehicle_info)
                <div class="sm:col-span-2"><dt class="text-slate-500">Armada</dt><dd class="font-semibold text-slate-900">{{ $partner->vehicle_info }}</dd></div>
            @endif
            @if ($partner->languages)
                <div class="sm:col-span-2"><dt class="text-slate-500">Bahasa</dt><dd class="font-semibold text-slate-900">{{ $partner->languages }}</dd></div>
            @endif
            @if ($partner->accommodation)
                <div class="sm:col-span-2"><dt class="text-slate-500">Penginapan di website</dt><dd class="font-semibold text-slate-900">{{ $partner->accommodation->name }}</dd></div>
            @endif
        </dl>

        <p class="mt-6 rounded-xl bg-slate-50 p-3 text-sm text-slate-600">Data usaha diubah oleh admin. Hubungi admin jika ada perubahan. Password bisa diganti di menu Profil & password.</p>
    </div>
@endsection
