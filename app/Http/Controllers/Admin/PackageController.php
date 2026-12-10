<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Master data paket wisata (CRUD, khusus admin).
 * Satu paket berisi banyak destinasi (dipilih per hari) + satu penginapan + itinerary.
 */
class PackageController extends Controller
{
    public const MAX_DAYS = 7;

    public function index(Request $request)
    {
        $query = Package::with('accommodation')->withCount(['destinations', 'orders']);

        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->input('q').'%');
        }

        if ($request->filled('durasi')) {
            $query->where('duration_days', $request->input('durasi'));
        }

        return view('admin.packages.index', ['packages' => $query->orderBy('duration_days')->orderBy('price')->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.packages.form', $this->formData(new Package([
            'trip_type' => 'private', 'duration_days' => 2, 'duration_nights' => 1, 'min_pax' => 2, 'max_pax' => 15, 'is_active' => true,
        ])));
    }

    public function store(Request $request)
    {
        [$data, $destinations, $tiers] = $this->validatedData($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('paket', 'public');
        }

        DB::transaction(function () use ($data, $destinations, $tiers) {
            $package = Package::create($data);
            $package->destinations()->sync($destinations);
            $package->prices()->createMany($tiers);
        });

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        $package->load(['destinations', 'prices', 'partnerAssignments.partner']);

        return view('admin.packages.form', $this->formData($package));
    }

    public function update(Request $request, Package $package)
    {
        [$data, $destinations, $tiers] = $this->validatedData($request, $package);
        $fotoLama = $package->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('paket', 'public');
        } else {
            unset($data['photo']);
        }

        DB::transaction(function () use ($package, $data, $destinations, $tiers) {
            $package->update($data);
            $package->destinations()->sync($destinations);
            $package->prices()->delete();
            $package->prices()->createMany($tiers);
        });

        if ($request->hasFile('photo') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(Package $package)
    {
        if ($package->orders()->exists()) {
            $package->update(['is_active' => false]);

            return back()->with('success', 'Paket sudah pernah dipesan, jadi dinonaktifkan (bukan dihapus).');
        }

        $foto = $package->photo;
        $package->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil dihapus.');
    }

    private function formData(Package $package): array
    {
        return [
            'package' => $package,
            'destinations' => Destination::with('category')->orderBy('name')->get(),
            'accommodations' => Accommodation::orderBy('name')->get(),
            // Mitra aktif + yang sudah terpasang (walau nonaktif), untuk bagian "Mitra pelaksana".
            'partners' => Partner::where('is_active', true)
                ->orWhereIn('id', $package->exists ? $package->partnerAssignments->pluck('partner_id') : [])
                ->orderBy('name')->get()->groupBy('type'),
            // destination_id => hari ke-berapa (untuk mencentang pilihan lama)
            'selected' => old('days', $package->destinations->pluck('pivot.day', 'id')->all()),
            'maxDays' => self::MAX_DAYS,
            'tiers' => old('tier_pax')
                ? collect(old('tier_pax'))->map(fn ($pax, $i) => ['min_pax' => $pax, 'price' => old('tier_price')[$i] ?? null])->all()
                : $package->prices->map->only(['min_pax', 'price'])->all(),
        ];
    }

    /**
     * @return array{0: array, 1: array<int, array{day:int}>, 2: array<int, array{min_pax:int, price:int}>}
     */
    private function validatedData(Request $request, ?Package $package = null): array
    {
        // Destinasi yang tidak dipilih harinya ("—") dibuang dulu sebelum divalidasi.
        $request->merge(['days' => array_filter((array) $request->input('days', []), fn ($day) => $day !== null && $day !== '')]);

        $validator = validator($request->all(), [
            'name' => ['required', 'string', 'max:150', Rule::unique('packages', 'name')->ignore($package)],
            'trip_type' => ['required', Rule::in(array_keys(Package::TYPES))],
            'schedule' => ['nullable', 'required_if:trip_type,open', 'string', 'max:120'],
            'tier_pax' => ['nullable', 'array', 'max:12'],
            'tier_pax.*' => ['nullable', 'integer', 'between:1,50', 'distinct'],
            'tier_price' => ['nullable', 'array', 'max:12'],
            'tier_price.*' => ['nullable', 'required_with:tier_pax.*', 'integer', 'min:50000', 'max:100000000'],
            'accommodation_id' => ['nullable', 'exists:accommodations,id'],
            'duration_days' => ['required', 'integer', 'between:1,'.self::MAX_DAYS],
            'duration_nights' => ['required', 'integer', 'min:0', 'lt:duration_days'],
            'price' => ['required', 'integer', 'min:50000', 'max:100000000'],
            'min_pax' => ['required', 'integer', 'between:1,50'],
            'max_pax' => ['required', 'integer', 'between:1,50', 'gte:min_pax'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'includes' => ['required', 'string', 'max:3000'],
            'excludes' => ['nullable', 'string', 'max:3000'],
            'meeting_point' => ['nullable', 'string', 'max:150'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'days' => ['required', 'array', 'min:1'],
            'days.*' => ['integer', 'between:1,'.self::MAX_DAYS],
            'itinerary_title' => ['nullable', 'array'],
            'itinerary_title.*' => ['nullable', 'string', 'max:120'],
            'itinerary_activities' => ['nullable', 'array'],
            'itinerary_activities.*' => ['nullable', 'string', 'max:1500'],
        ], [
            'days.required' => 'Pilih minimal satu destinasi.',
            'schedule.required_if' => 'Open trip wajib punya jadwal keberangkatan.',
            'tier_pax.*.distinct' => 'Jumlah peserta di tabel harga tidak boleh dobel.',
            'tier_price.*.required_with' => 'Isi harga untuk setiap baris jumlah peserta.',
            'duration_nights.lt' => 'Jumlah malam harus lebih kecil dari jumlah hari.',
            'max_pax.gte' => 'Peserta maksimal tidak boleh lebih kecil dari peserta minimal.',
        ], [
            'name' => 'nama paket',
            'accommodation_id' => 'penginapan',
            'duration_days' => 'jumlah hari',
            'duration_nights' => 'jumlah malam',
            'price' => 'harga per orang',
            'min_pax' => 'peserta minimal',
            'max_pax' => 'peserta maksimal',
            'summary' => 'ringkasan',
            'description' => 'deskripsi',
            'includes' => 'termasuk',
            'excludes' => 'tidak termasuk',
            'photo' => 'foto',
        ]);

        // Hari destinasi tidak boleh melebihi durasi paket; paket menginap wajib punya penginapan.
        $validator->after(function (Validator $v) use ($request) {
            $durasi = (int) $request->input('duration_days');
            if (collect($request->input('days', []))->contains(fn ($day) => (int) $day > $durasi)) {
                $v->errors()->add('days', "Ada destinasi yang dijadwalkan melebihi durasi paket ({$durasi} hari).");
            }
            if ((int) $request->input('duration_nights') > 0 && ! $request->filled('accommodation_id')) {
                $v->errors()->add('accommodation_id', 'Paket yang menginap wajib memilih penginapan.');
            }
        });

        $validated = $validator->validate();

        // Susun itinerary dari input per hari.
        $itinerary = [];
        for ($day = 1; $day <= $validated['duration_days']; $day++) {
            $activities = array_values(array_filter(array_map('trim', preg_split('/\r\n|\n/', (string) ($validated['itinerary_activities'][$day] ?? '')))));
            $title = trim((string) ($validated['itinerary_title'][$day] ?? ''));
            if ($title !== '' || $activities) {
                $itinerary[] = ['day' => $day, 'title' => $title ?: "Hari {$day}", 'activities' => $activities];
            }
        }

        $destinations = collect($validated['days'])->mapWithKeys(fn ($day, $id) => [(int) $id => ['day' => (int) $day]])->all();

        // Harga bertingkat (hanya baris yang diisi). Harga "mulai dari" = harga tier termurah.
        $tiers = collect($validated['tier_pax'] ?? [])
            ->map(fn ($pax, $i) => ['min_pax' => (int) $pax, 'price' => (int) ($validated['tier_price'][$i] ?? 0)])
            ->filter(fn ($tier) => $tier['min_pax'] > 0 && $tier['price'] > 0)
            ->sortBy('min_pax')->values()->all();

        $data = collect($validated)->except(['days', 'itinerary_title', 'itinerary_activities', 'tier_pax', 'tier_price'])->all();
        if ($tiers) {
            $data['price'] = min(array_column($tiers, 'price'));
        }
        $data['slug'] = Str::slug($validated['name']);
        $data['itinerary'] = $itinerary;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return [$data, $destinations, $tiers];
    }
}
