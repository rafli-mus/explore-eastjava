<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Master data armada sewa mobil (CRUD + upload foto, khusus admin).
 */
class VehicleController extends Controller
{
    public function index()
    {
        return view('admin.vehicles.index', ['vehicles' => Vehicle::withCount('messages')->orderBy('price_per_day')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.vehicles.form', ['vehicle' => new Vehicle(['type' => 'mpv', 'is_active' => true]), 'types' => Vehicle::TYPES]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('armada', 'public');
        }
        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Armada berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.form', ['vehicle' => $vehicle, 'types' => Vehicle::TYPES]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $this->validatedData($request, $vehicle);
        $fotoLama = $vehicle->photo;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('armada', 'public');
        } else {
            unset($validated['photo']);
        }

        $vehicle->update($validated);

        if ($request->hasFile('photo') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('admin.vehicles.index')->with('success', 'Armada berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $foto = $vehicle->photo;
        $vehicle->delete(); // pesan sewa yang terkait tetap ada (vehicle_id jadi null)

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return back()->with('success', 'Armada dihapus.');
    }

    private function validatedData(Request $request, ?Vehicle $vehicle = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('vehicles', 'name')->ignore($vehicle)],
            'type' => ['required', Rule::in(array_keys(Vehicle::TYPES))],
            'capacity' => ['required', 'integer', 'between:1,40'],
            'price_per_day' => ['required', 'integer', 'min:100000', 'max:10000000'],
            'description' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [], ['name' => 'nama armada', 'type' => 'tipe', 'capacity' => 'kapasitas', 'price_per_day' => 'harga per hari', 'description' => 'deskripsi', 'photo' => 'foto']);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
