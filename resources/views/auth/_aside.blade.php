{{-- Panel foto di kiri halaman login/daftar --}}
<div class="relative hidden overflow-hidden text-white lg:block">
    <img src="{{ asset('storage/destinasi/kawah-ijen.jpg') }}" alt="Kawah Ijen" class="absolute inset-0 size-full animate-ken-burns object-cover">
    <div class="photo-shade absolute inset-0"></div>
    <div class="relative flex h-full flex-col justify-between p-10">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            @include('partials.logo')
            <span class="font-display text-xl font-semibold">{{ config('wisata.name') }}</span>
        </a>
        <div>
            <p class="font-display text-4xl leading-tight font-semibold">{!! $headline !!}</p>
            <ul class="mt-8 space-y-3 text-white/85">
                @foreach (['Paket lengkap: penginapan, transport, tiket', 'Bayar DP 30% dulu, sisanya sebelum berangkat', 'Bisa tambah ekstensi sunrise Bromo'] as $point)
                    <li class="flex items-center gap-3">
                        <span class="grid size-6 place-items-center rounded-full bg-sun text-xs font-bold text-brand-950">✓</span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>
        <p class="text-xs text-white/60">Kawah Ijen, Banyuwangi</p>
    </div>
</div>
