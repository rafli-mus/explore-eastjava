{{-- Satu keberangkatan: tanggal + jam + paket, berisi satu atau beberapa rombongan (open trip). --}}
@php
    $judulPeran = ['kendaraan' => 'Jemput', 'guide' => 'Standby', 'penginapan' => 'Check-in'][$grup['role']] ?? 'Mulai';
@endphp
<div class="card overflow-hidden">
    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/60 p-4 sm:p-5">
        <div class="min-w-0">
            <p class="text-xs font-semibold tracking-wide text-brand-700 uppercase">{{ $judulPeran }} {{ $grup['starts_at']->translatedFormat('l, j M Y') }} · pukul {{ $grup['starts_at']->format('H.i') }}</p>
            <h3 class="mt-1 font-display text-lg font-semibold text-slate-900">{{ $grup['package']->name }}</h3>
        </div>
        <div class="flex gap-2 text-sm">
            <span class="chip bg-white text-slate-700 ring-1 ring-slate-200">{{ $grup['pax'] }} orang</span>
            <span class="chip bg-white text-slate-700 ring-1 ring-slate-200">{{ $grup['tasks']->count() }} rombongan</span>
        </div>
    </div>
    <ul class="divide-y divide-slate-100">
        @foreach ($grup['tasks'] as $task)
            <li class="flex flex-wrap items-center gap-3 p-4 sm:px-5">
                <div class="min-w-0 basis-full sm:basis-0 sm:flex-1">
                    <p class="font-semibold text-slate-900">{{ $task->contact_name }} <span class="font-normal text-slate-500">· {{ $task->pax }} orang</span></p>
                    <p class="text-sm text-slate-500">{{ $task->order->code }} · <a href="tel:{{ $task->contact_phone }}" class="text-brand-700">{{ $task->contact_phone }}</a>@if ($task->location) · {{ $task->location }}@endif</p>
                </div>
                <x-status-badge :status="$task->status" :label="$task->statusLabel()" />
                <a href="{{ route('mitra.tasks.show', $task) }}" class="btn {{ $task->status === 'baru' ? 'btn-primary' : 'btn-secondary' }} btn-sm ml-auto min-h-11 sm:ml-0 sm:min-h-0">{{ $task->status === 'baru' ? 'Tanggapi' : 'Detail' }}</a>
            </li>
        @endforeach
    </ul>
</div>
