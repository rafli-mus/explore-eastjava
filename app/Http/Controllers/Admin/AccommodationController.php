<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Master data penginapan (CRUD + upload foto, khusus admin).
 */
class AccommodationController extends Controller
{
    public function index(Request $request)
    {
        $query = Accommodation::withCount('packages');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(fn ($b) => $b->where('name', 'like', "%{$q}%")->orWhere('kecamatan', 'like', "%{$q}%"));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        return view('admin.accommodations.index', [
            'accommodations' => $query->orderBy('name')->paginate(10)->withQueryString(),
            'types' => Accommodation::TYPES,
        ]);
    }

    public function create()
    {
        return view('admin.accommodations.form', [
            'accommodation' => new Accommodation(['kabupaten' => 'Banyuwangi', 'is_active' => true]),
            'types' => Accommodation::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('penginapan', 'public');
        }

        Accommodation::create($validated);

        return redirect()->route('admin.accommodations.index')->with('success', 'Penginapan berhasil ditambahkan.');
    }

    public function edit(Accommodation $accommodation)
    {
        return view('admin.accommodations.form', ['accommodation' => $accommodation, 'types' => Accommodation::TYPES]);
    }

    public function update(Request $request, Accommodation $accommodation)
    {
        $validated = $this->validatedData($request, $accommodation);
        $fotoLama = $accommodation->photo;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('penginapan', 'public');
        } else {
            unset($validated['photo']);
        }

        $accommodation->update($validated);

        if ($request->hasFile('photo') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('admin.accommodations.index')->with('success', 'Penginapan berhasil diperbarui.');
    }

    public function destroy(Accommodation $accommodation)
    {
        if ($accommodation->packages()->exists()) {
            $accommodation->update(['is_active' => false]);

            return back()->with('success', 'Penginapan dipakai di paket wisata, jadi dinonaktifkan (bukan dihapus).');
        }

        $foto = $accommodation->photo;
        $accommodation->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.accommodations.index')->with('success', 'Penginapan berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Accommodation $accommodation = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('accommodations', 'name')->ignore($accommodation)],
            'type' => ['required', Rule::in(array_keys(Accommodation::TYPES))],
            'stars' => ['nullable', 'integer', 'between:1,5'],
            'kecamatan' => ['required', 'string', 'max:60'],
            'kabupaten' => ['required', 'string', 'max:60'],
            'price_per_night' => ['required', 'integer', 'min:50000', 'max:20000000'],
            'facilities' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [], [
            'name' => 'nama penginapan',
            'type' => 'tipe',
            'stars' => 'bintang',
            'price_per_night' => 'harga per malam',
            'facilities' => 'fasilitas',
            'description' => 'deskripsi',
            'photo' => 'foto',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
