@extends('layouts.site')

@section('title', 'Kontak & FAQ')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Kontak',
        'title' => 'Ada yang bisa <span class="text-brand-600">kami bantu?</span>',
        'subtitle' => 'Tanya paket, atau minta trip custom untuk rombongan. Admin membalas lewat WhatsApp maksimal 1×24 jam.',
    ])

    <section class="container-site grid gap-8 lg:grid-cols-[1.3fr_1fr]">
        @php
            $subject = old('subject', request('keperluan', 'umum'));
        @endphp
        <form id="form" method="POST" action="{{ route('kontak.store') }}" class="card space-y-5 rounded-3xl p-6 sm:p-8" data-contact-form novalidate>
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="label">Nama</label>
                    <input id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" class="input @error('name') input-error @enderror">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="label">No. WhatsApp</label>
                    <input id="phone" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" placeholder="08xxxxxxxxxx" class="input @error('phone') input-error @enderror">
                    @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="label">Email (opsional)</label>
                    <input id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="input @error('email') input-error @enderror">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="subject" class="label">Keperluan</label>
                    <select id="subject" name="subject" class="input @error('subject') input-error @enderror">
                        @foreach ($subjects as $value => $label)
                            <option value="{{ $value }}" @selected($subject === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('subject') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="body" class="label">Pesan</label>
                <textarea id="body" name="body" rows="5" placeholder="Ceritakan kebutuhanmu: jumlah orang, tanggal, destinasi impian…" class="input @error('body') input-error @enderror">{{ old('body') }}</textarea>
                @error('body') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <button class="btn btn-primary btn-lg w-full rounded-full sm:w-auto">Kirim pesan</button>
        </form>

        <aside class="space-y-5">
            <div class="card rounded-3xl p-6">
                <p class="font-display text-xl font-semibold text-slate-900">Kantor kami</p>
                <ul class="mt-4 space-y-2 text-sm text-slate-600">
                    <li>{{ config('wisata.address') }}</li>
                    <li>WhatsApp: {{ config('wisata.phone') }}</li>
                    <li>Email: {{ config('wisata.email') }}</li>
                </ul>
                <dl class="mt-4 space-y-1 border-t border-slate-100 pt-4 text-sm">
                    @foreach (config('wisata.hours') as $day => $time)
                        <div class="flex justify-between"><dt class="text-slate-500">{{ $day }}</dt><dd class="font-semibold">{{ $time }}</dd></div>
                    @endforeach
                </dl>
            </div>
            {{-- Google Maps (embed). Alamat kantor adalah alamat contoh untuk situs demo. --}}
            <div class="card overflow-hidden rounded-3xl">
                <iframe src="https://maps.google.com/maps?q={{ urlencode(config('wisata.address')) }}&z=15&hl=id&output=embed" class="block h-64 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi kantor di Google Maps" allowfullscreen></iframe>
                <p class="px-5 py-3 text-xs text-slate-500">Alamat contoh (situs demo) · <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(config('wisata.address')) }}" target="_blank" rel="noopener" class="font-semibold text-brand-700">Buka di Google Maps ↗</a></p>
            </div>
        </aside>
    </section>

    <section id="faq" class="container-site mt-20 max-w-3xl">
        <h2 class="text-center font-display text-3xl font-semibold text-slate-900">Pertanyaan yang sering ditanyakan</h2>
        <div class="mt-8 space-y-3">@include('partials.faq')</div>
    </section>
@endsection
