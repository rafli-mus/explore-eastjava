{{--
    Mitra pelaksana paket. Form terpisah dari form paket (disimpan ke admin.packages.partners.update).
    Jam bisa diisi otomatis dari jam pertama di itinerary hari yang dipilih (contoh "00.30 Penjemputan" -> 00:30).
--}}
@php
    $rows = old('partners', $package->partnerAssignments->map(fn ($a) => [
        'partner_id' => $a->partner_id, 'role' => $a->role, 'day' => $a->day, 'time' => substr($a->time, 0, 5),
        'location' => $a->location, 'nights' => $a->nights, 'instructions' => $a->instructions,
    ])->all());
    $itinerary = collect($package->itinerary ?? [])->mapWithKeys(fn ($h) => [$h['day'] => $h['activities'] ?? []]);
@endphp

<form id="mitra-pelaksana" method="POST" action="{{ route('admin.packages.partners.update', $package) }}" class="card mx-auto mt-6 max-w-6xl p-5 sm:p-6"
      data-itinerary='@json($itinerary)'>
    @csrf @method('PUT')
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="font-display text-xl font-semibold text-slate-900">Mitra pelaksana</h3>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">Saat pembayaran pertama diverifikasi, setiap mitra di bawah ini otomatis mendapat tugas: kendaraan (jam jemput), guide (jam standby), penginapan (check-in).</p>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" data-add-partner>+ Tambah mitra</button>
    </div>

    @if ($errors->has('partners.*'))
        <p class="error-text mt-3">{{ collect($errors->get('partners.*'))->flatten()->first() }}</p>
    @endif

    <div class="mt-4 space-y-3" data-partner-rows>
        @foreach ($rows as $i => $row)
            @include('admin.packages.partials.mitra-row', ['i' => $i, 'row' => $row])
        @endforeach
    </div>
    <p class="mt-3 text-sm text-slate-400" data-partner-empty @if (count($rows)) hidden @endif>Belum ada mitra. Tugas tidak akan terkirim untuk paket ini.</p>

    <template data-partner-template>
        @include('admin.packages.partials.mitra-row', ['i' => '__I__', 'row' => ['day' => 1, 'nights' => 0]])
    </template>

    <div class="mt-5 flex justify-end">
        <button class="btn btn-primary">Simpan mitra pelaksana</button>
    </div>
</form>

<script>
    (() => {
        const form = document.getElementById('mitra-pelaksana');
        const rows = form.querySelector('[data-partner-rows]');
        const itinerary = JSON.parse(form.dataset.itinerary || '{}');
        let next = {{ count($rows) }};

        // Jam pertama di itinerary hari tertentu, format "HH.MM ..." -> "HH:MM".
        const jamItinerary = (day) => {
            for (const kegiatan of itinerary[day] || []) {
                const m = /^(\d{2})\.(\d{2})/.exec(kegiatan.trim());
                if (m) return `${m[1]}:${m[2]}`;
            }
            return null;
        };

        const sinkron = (row) => {
            const opt = row.querySelector('[data-partner-select]').selectedOptions[0];
            const type = opt?.dataset.type || '';
            row.querySelector('[data-role]').value = type;
            row.querySelector('[data-nights-wrap]').hidden = type !== 'penginapan';
        };

        form.addEventListener('change', (e) => {
            const row = e.target.closest('[data-partner-row]');
            if (row && e.target.matches('[data-partner-select]')) sinkron(row);
        });

        form.addEventListener('click', (e) => {
            const row = e.target.closest('[data-partner-row]');
            if (e.target.matches('[data-remove-partner]')) {
                row.remove();
                form.querySelector('[data-partner-empty]').hidden = rows.children.length > 0;
            }
            if (e.target.matches('[data-fill-time]')) {
                const jam = jamItinerary(row.querySelector('[data-day]').value);
                if (jam) row.querySelector('[data-time]').value = jam;
                else alert('Itinerary hari ini belum punya jam (contoh: "00.30 Penjemputan").');
            }
        });

        form.querySelector('[data-add-partner]').addEventListener('click', () => {
            const html = form.querySelector('[data-partner-template]').innerHTML.replaceAll('__I__', next++);
            rows.insertAdjacentHTML('beforeend', html);
            form.querySelector('[data-partner-empty]').hidden = true;
        });

        rows.querySelectorAll('[data-partner-row]').forEach(sinkron);
    })();
</script>
