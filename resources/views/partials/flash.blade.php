{{-- Notifikasi melayang di kanan atas; hilang sendiri setelah 5 detik (app.js). --}}
@if (session('success') || session('error'))
    <div class="no-print pointer-events-none fixed inset-x-4 top-20 z-50 flex flex-col items-end gap-3 sm:inset-x-auto sm:right-6">
        @foreach (['success' => session('success'), 'error' => session('error')] as $type => $message)
            @if ($message)
                <div data-toast role="{{ $type === 'error' ? 'alert' : 'status' }}"
                     class="pointer-events-auto flex w-full max-w-sm animate-toast items-start gap-3 rounded-2xl border bg-white p-4 shadow-xl shadow-slate-900/10
                            {{ $type === 'success' ? 'border-brand-200' : 'border-rose-200' }}">
                    <span class="grid size-8 shrink-0 place-items-center rounded-full {{ $type === 'success' ? 'bg-brand-100 text-brand-700' : 'bg-rose-100 text-rose-600' }}">
                        @if ($type === 'success')
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                        @else
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 8v5m0 3h.01"/></svg>
                        @endif
                    </span>
                    <div class="flex-1 text-sm">
                        <p class="font-semibold text-slate-900">{{ $type === 'success' ? 'Berhasil' : 'Gagal' }}</p>
                        <p class="mt-0.5 text-slate-600">{{ $message }}</p>
                    </div>
                    <button type="button" data-toast-close class="text-slate-400 hover:text-slate-600" aria-label="Tutup">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            @endif
        @endforeach
    </div>
@endif
