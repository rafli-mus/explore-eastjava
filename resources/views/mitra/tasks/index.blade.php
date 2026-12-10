@extends('layouts.panel')

@section('title', 'Semua Tugas')

@section('content')
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('mitra.tasks.index') }}" class="chip min-h-9 {{ ! $status ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200' }}">Semua</a>
        @foreach (\App\Models\PartnerTask::STATUSES as $key => $label)
            <a href="{{ route('mitra.tasks.index', ['status' => $key]) }}" class="chip min-h-9 {{ $status === $key ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="card mt-4 overflow-hidden">
        <ul class="divide-y divide-slate-100">
            @forelse ($tasks as $task)
                <li class="flex flex-wrap items-center gap-3 p-4 sm:px-6">
                    <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-brand-50 text-center text-brand-800">
                        <span class="text-lg leading-none font-bold">{{ $task->starts_at->format('j') }}</span>
                        <span class="text-[11px] uppercase">{{ $task->starts_at->translatedFormat('M') }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold text-slate-900">{{ $task->order->package->name }}</p>
                        <p class="text-sm text-slate-500">{{ $task->order->code }} · pukul {{ $task->starts_at->format('H.i') }} · {{ $task->contact_name }}, {{ $task->pax }} orang</p>
                    </div>
                    <x-status-badge :status="$task->status" :label="$task->statusLabel()" />
                    <a href="{{ route('mitra.tasks.show', $task) }}" class="btn btn-secondary btn-sm min-h-11 sm:min-h-0">Detail</a>
                </li>
            @empty
                <li class="p-12 text-center text-sm text-slate-400">Belum ada tugas.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">{{ $tasks->links() }}</div>
@endsection
