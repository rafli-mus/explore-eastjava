{{-- Admin: status tugas setiap mitra untuk pesanan ini. --}}
<div class="card p-5 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="font-display text-xl font-semibold text-slate-900">Tugas mitra</h3>
        <a href="{{ route('admin.packages.edit', $order->package) }}#mitra-pelaksana" class="text-sm font-semibold text-brand-700">Atur mitra paket →</a>
    </div>

    @if ($order->partnerTasks->isEmpty())
        <p class="mt-3 text-sm text-slate-500">
            {{ $order->status === 'pending' ? 'Tugas dikirim otomatis ke mitra setelah pembayaran pertama diverifikasi.' : 'Belum ada tugas. Paket ini belum punya mitra pelaksana.' }}
        </p>
    @else
        <ul class="mt-4 space-y-3">
            @foreach ($order->partnerTasks as $task)
                @php
                    $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $task->partner->phone));
                @endphp
                <li class="rounded-2xl border border-slate-200 p-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold tracking-wide text-slate-400 uppercase">{{ \App\Models\Partner::TYPES[$task->role] ?? $task->role }}</p>
                            <p class="font-semibold text-slate-900">{{ $task->partner->name }}</p>
                            <p class="text-sm text-slate-500">{{ $task->starts_at->translatedFormat('l, j M Y · H.i') }}@if ($task->location) · {{ $task->location }}@endif</p>
                        </div>
                        <x-status-badge :status="$task->status" :label="$task->statusLabel()" />
                    </div>

                    @if ($task->partner_note)
                        <p class="mt-2 text-sm {{ $task->status === 'ditolak' ? 'text-rose-700' : 'text-slate-600' }}">
                            <span class="font-semibold">{{ $task->status === 'ditolak' ? 'Alasan:' : 'Catatan mitra:' }}</span> {{ $task->partner_note }}
                        </p>
                    @endif
                    @if ($task->status === 'baru' && $task->created_at->lt(now()->subDay()))
                        <p class="mt-2 text-sm text-amber-700">Belum direspons lebih dari 24 jam.</p>
                    @endif

                    <div class="mt-3 flex flex-wrap items-end gap-2">
                        <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode($task->message) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm min-h-11 sm:min-h-0">Hubungi via WA</a>

                        @if ($task->status === 'ditolak')
                            <form method="POST" action="{{ route('admin.tasks.reassign', $task) }}" class="flex flex-1 flex-wrap gap-2">
                                @csrf
                                <select name="partner_id" required class="input min-w-48 flex-1 py-2 text-sm" aria-label="Mitra pengganti">
                                    <option value="">Pilih mitra pengganti…</option>
                                    @foreach (($penggantiMitra[$task->role] ?? collect())->where('id', '!=', $task->partner_id) as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} · {{ $p->kabupaten }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-primary btn-sm min-h-11 sm:min-h-0">Alihkan</button>
                            </form>
                        @endif
                    </div>
                    @error('partner_id') <p class="error-text">{{ $message }}</p> @enderror
                </li>
            @endforeach
        </ul>
    @endif
</div>
