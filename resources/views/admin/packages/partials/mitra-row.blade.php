{{-- Satu baris mitra pelaksana. $i = indeks baris, $row = nilai awal. --}}
<div data-partner-row class="grid gap-3 rounded-2xl border border-slate-200 p-4 sm:grid-cols-2 lg:grid-cols-[1.4fr_90px_130px_1.2fr_80px_auto]">
    <div>
        <label class="label">Mitra</label>
        <select name="partners[{{ $i }}][partner_id]" data-partner-select required class="input">
            <option value="">Pilih mitra…</option>
            @foreach (\App\Models\Partner::TYPES as $type => $label)
                @if (isset($partners[$type]))
                    <optgroup label="{{ $label }}">
                        @foreach ($partners[$type] as $p)
                            <option value="{{ $p->id }}" data-type="{{ $type }}" @selected((string) ($row['partner_id'] ?? '') === (string) $p->id)>{{ $p->name }}{{ $p->is_active ? '' : ' (nonaktif)' }}</option>
                        @endforeach
                    </optgroup>
                @endif
            @endforeach
        </select>
        <input type="hidden" name="partners[{{ $i }}][role]" value="{{ $row['role'] ?? '' }}" data-role>
    </div>
    <div>
        <label class="label">Hari ke</label>
        <select name="partners[{{ $i }}][day]" data-day class="input min-h-11">
            @for ($d = 1; $d <= max(1, $package->duration_days); $d++)
                <option value="{{ $d }}" @selected((int) ($row['day'] ?? 1) === $d)>H{{ $d }}</option>
            @endfor
        </select>
    </div>
    <div>
        <label class="label">Jam</label>
        <div class="flex gap-1">
            <input type="time" name="partners[{{ $i }}][time]" value="{{ $row['time'] ?? '' }}" data-time required class="input min-w-0">
            <button type="button" data-fill-time class="rounded-lg px-2 text-xs font-semibold text-brand-700 hover:bg-brand-50" title="Ambil dari itinerary">↺</button>
        </div>
    </div>
    <div>
        <label class="label">Lokasi / titik kumpul</label>
        <input name="partners[{{ $i }}][location]" value="{{ $row['location'] ?? '' }}" maxlength="150" class="input" placeholder="Paltuding / Stasiun Malang">
    </div>
    <div data-nights-wrap @if (($row['role'] ?? '') !== 'penginapan') hidden @endif>
        <label class="label">Malam</label>
        <input type="number" min="1" name="partners[{{ $i }}][nights]" value="{{ ($row['nights'] ?? 0) ?: 1 }}" class="input">
    </div>
    <div class="flex items-end">
        <button type="button" data-remove-partner class="btn btn-sm min-h-11 w-full border border-rose-200 text-rose-600 hover:bg-rose-50">Hapus</button>
    </div>
    <div class="sm:col-span-2 lg:col-span-6">
        <label class="label">Catatan untuk mitra (opsional)</label>
        <input name="partners[{{ $i }}][instructions]" value="{{ $row['instructions'] ?? '' }}" maxlength="255" class="input" placeholder="Siapkan masker gas untuk peserta">
    </div>
</div>
