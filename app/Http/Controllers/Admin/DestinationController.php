<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Master data destinasi wisata (CRUD + upload foto, khusus admin).
 */
class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('category')->withCount('packages');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(fn ($b) => $b->where('name', 'like', "%{$q}%")->orWhere('kecamatan', 'like', "%{$q}%"));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('jenis')) {
            match ($request->input('jenis')) {
                'tersembunyi' => $query->where('is_hidden_gem', true),
                'luar' => $query->where('is_addon', true),
                'nonaktif' => $query->where('is_active', false),
                default => null,
            };
        }

        return view('admin.destinations.index', [
            'destinations' => $query->orderBy('name')->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.destinations.form', [
            'destination' => new Destination(['kabupaten' => 'Banyuwangi', 'is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('destinasi', 'public');
        }

        Destination::create($validated);

        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.form', [
            'destination' => $destination,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Destination $destination)
    {
        $validated = $this->validatedData($request, $destination);
        $fotoLama = $destination->photo;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('destinasi', 'public');
            $validated['photo_credit'] = $validated['photo_credit'] ?? null;
        } else {
            unset($validated['photo']);
        }

        $destination->update($validated);

        if ($request->hasFile('photo') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function destroy(Destination $destination)
    {
        // Destinasi yang sudah dipakai di paket tidak dihapus, cukup dinonaktifkan.
        if ($destination->packages()->exists()) {
            $destination->update(['is_active' => false]);

            return back()->with('success', 'Destinasi dipakai di paket wisata, jadi dinonaktifkan (bukan dihapus).');
        }

        $foto = $destination->photo;
        $destination->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Destination $destination = null): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120', Rule::unique('destinations', 'name')->ignore($destination)],
            'kecamatan' => ['required', 'string', 'max:60'],
            'kabupaten' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'min:30', 'max:3000'],
            'ticket_price' => ['required', 'integer', 'min:0', 'max:5000000'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-11,6'],
            'longitude' => ['nullable', 'numeric', 'between:95,141'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'photo_credit' => ['nullable', 'string', 'max:255'],
        ], [
            'latitude.between' => 'Latitude harus berada di wilayah Indonesia (-11 sampai 6).',
            'longitude.between' => 'Longitude harus berada di wilayah Indonesia (95 sampai 141).',
        ], [
            'category_id' => 'kategori',
            'name' => 'nama destinasi',
            'description' => 'deskripsi',
            'ticket_price' => 'harga tiket',
            'opening_hours' => 'jam buka',
            'photo' => 'foto',
            'photo_credit' => 'kredit foto',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_hidden_gem'] = $request->boolean('is_hidden_gem');
        $validated['is_addon'] = $request->boolean('is_addon');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
