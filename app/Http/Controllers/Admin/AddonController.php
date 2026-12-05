<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Master data layanan tambahan (add-on) seperti sewa kuda Bromo, porter, dokumentasi, sewa alat.
 */
class AddonController extends Controller
{
    public function index()
    {
        return view('admin.addons.index', [
            'addons' => Addon::with('destination')->withCount('orders')->orderBy('name')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.addons.form', [
            'addon' => new Addon(['unit' => 'orang', 'is_active' => true]),
            'destinations' => Destination::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        Addon::create($this->validatedData($request));

        return redirect()->route('admin.addons.index')->with('success', 'Layanan tambahan berhasil ditambahkan.');
    }

    public function edit(Addon $addon)
    {
        return view('admin.addons.form', [
            'addon' => $addon,
            'destinations' => Destination::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Addon $addon)
    {
        $addon->update($this->validatedData($request));

        return redirect()->route('admin.addons.index')->with('success', 'Layanan tambahan berhasil diperbarui.');
    }

    public function destroy(Addon $addon)
    {
        if ($addon->orders()->exists()) {
            $addon->update(['is_active' => false]);

            return back()->with('success', 'Add-on sudah pernah dipesan, jadi dinonaktifkan (bukan dihapus).');
        }

        $addon->delete();

        return back()->with('success', 'Layanan tambahan dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:20000000'],
            'unit' => ['required', Rule::in(['orang', 'grup'])],
            'destination_id' => ['nullable', 'exists:destinations,id'],
        ], [], ['name' => 'nama layanan', 'price' => 'harga', 'unit' => 'satuan', 'destination_id' => 'destinasi']);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
