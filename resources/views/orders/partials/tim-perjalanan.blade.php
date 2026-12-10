{{--
    Client: kendaraan, guide, dan penginapan untuk trip ini.
    Detail mitra baru tampil setelah mitra menerima tugas.
--}}
@php($tim = $order->partnerTeam())
@if (in_array($order->status, ['confirmed', 'done'], true) && $tim->isNotEmpty())
    <div class="card p-5 sm:p-6 {{ $cetak ?? false ? 'break-inside-avoid' : '' }}">
        <h3 class="font-display text-xl font-semibold text-slate-900">Tim perjalanan Anda</h3>
        <ul class="mt-4 grid gap-3 sm:grid-cols-2">
            @foreach ($tim as $task)
                @php($siap = in_array($task->status, ['diterima', 'selesai'], true))
                <li class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-xs font-semibold tracking-wide text-brand-700 uppercase">{{ \App\Models\Partner::TYPES[$task->role] ?? $task->role }}</p>
                    @if (! $siap)
                        <p class="mt-1 text-sm text-slate-500">Menunggu konfirmasi mitra</p>
                    @elseif ($task->role === 'penginapan')
                        <p class="mt-1 font-semibold text-slate-900">{{ $task->partner->accommodation?->name ?? $task->partner->name }}</p>
                        @if ($task->partner->address)<p class="text-sm text-slate-500">{{ $task->partner->address }}</p>@endif
                        <p class="mt-1 text-sm text-slate-600">Check-in {{ $task->starts_at->translatedFormat('l, j M Y') }}@if ($task->ends_at) · Check-out {{ $task->ends_at->translatedFormat('l, j M Y') }}@endif</p>
                    @else
                        <p class="mt-1 font-semibold text-slate-900">{{ $task->partner->name }}</p>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $task->role === 'kendaraan' ? 'Jemput' : 'Standby' }} {{ $task->starts_at->translatedFormat('l, j M Y') }} pukul {{ $task->starts_at->format('H.i') }}
                            @if ($task->location)<br>di {{ $task->location }}@endif
                        </p>
                        @if ($task->partner_note)<p class="mt-1 text-sm text-slate-500">{{ $task->partner_note }}</p>@endif
                        <a href="tel:{{ $task->partner->phone }}" class="mt-2 inline-block text-sm font-semibold text-brand-700">{{ $task->partner->phone }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
