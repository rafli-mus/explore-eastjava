{{-- Panel foto di kiri halaman login/daftar --}}
<div class="relative hidden overflow-hidden text-white lg:block">
    <img src="{{ asset('storage/destinasi/kawah-ijen.jpg') }}" alt="Kawah Ijen" class="absolute inset-0 size-full animate-ken-burns object-cover">
    <div class="photo-shade absolute inset-0"></div>
    <div class="relative flex h-full flex-col justify-between p-10">
        {{-- Logo lengkap di kartu krem (latar logo aslinya krem) --}}
        <a href="{{ route('home') }}" class="w-fit rounded-3xl bg-[#f7f4ec] p-2 shadow-xl shadow-black/30 transition hover:scale-[1.02]">
            <img src="{{ asset('images/logo-full.png') }}" alt="Logo {{ config('wisata.name') }}" class="h-40 w-auto">
        </a>
        <div>
            <p class="font-display text-4xl leading-tight font-semibold">{!! $headline !!}</p>
            <ul class="mt-8 space-y-3 text-white/85">
                @foreach (['Paket lengkap: penginapan, transport, tiket', 'Bayar DP 30% dulu, sisanya sebelum berangkat', 'Bromo, Ijen, Semeru, sampai pulau-pulau Madura'] as $point)
                    <li class="flex items-center gap-3">
                        <span class="grid size-6 place-items-center rounded-full bg-sun text-xs font-bold text-brand-950">✓</span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>
        <p class="text-xs text-white/60">Foto: Kawah Ijen, Banyuwangi (Wikimedia Commons)</p>
    </div>
</div>
