<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Master data mitra (kendaraan, guide, penginapan).
 * Membuat mitra = membuat akun login role "mitra" + data usahanya sekaligus.
 */
class PartnerController extends Controller
{
    public function index(Request $request)
    {
        $query = Partner::with('user', 'accommodation')->withCount([
            'tasks as tugas_aktif' => fn ($q) => $q->whereIn('status', ['baru', 'diterima']),
        ]);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(fn ($b) => $b->where('name', 'like', "%{$q}%")->orWhere('kabupaten', 'like', "%{$q}%"));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        return view('admin.partners.index', [
            'partners' => $query->orderBy('type')->orderBy('name')->paginate(10)->withQueryString(),
            'types' => Partner::TYPES,
        ]);
    }

    public function create()
    {
        return view('admin.partners.form', $this->formData(new Partner(['is_active' => true, 'type' => Partner::TYPE_KENDARAAN])));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data) {
            $user = new User(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'], 'password' => $data['password']]);
            $user->role = User::ROLE_MITRA;
            $user->save();

            Partner::create($this->partnerFields($data) + ['user_id' => $user->id]);
        });

        return redirect()->route('admin.partners.index')->with('success', 'Mitra '.$data['name'].' ditambahkan. Akun login: '.$data['email']);
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.form', $this->formData($partner->load('user')));
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $this->validatedData($request, $partner);

        DB::transaction(function () use ($data, $partner) {
            $partner->update($this->partnerFields($data));
            $user = $partner->user;
            $user->fill(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone']]);
            if (filled($data['password'] ?? null)) {
                $user->password = $data['password'];
            }
            $user->save();
        });

        return redirect()->route('admin.partners.index')->with('success', 'Mitra '.$partner->name.' diperbarui.');
    }

    // Mitra yang pernah punya tugas tidak dihapus, hanya dinonaktifkan (riwayat tetap ada).
    public function destroy(Partner $partner)
    {
        if ($partner->tasks()->exists() || \App\Models\PackagePartner::where('partner_id', $partner->id)->exists()) {
            $partner->update(['is_active' => false]);

            return back()->with('success', 'Mitra punya riwayat tugas / terpasang di paket, jadi dinonaktifkan (bukan dihapus).');
        }

        $partner->user->delete(); // partner ikut terhapus (cascade)

        return back()->with('success', 'Mitra dihapus.');
    }

    private function formData(Partner $partner): array
    {
        return [
            'partner' => $partner,
            'types' => Partner::TYPES,
            'accommodations' => Accommodation::orderBy('name')->get(['id', 'name', 'kabupaten']),
        ];
    }

    private function validatedData(Request $request, ?Partner $partner = null): array
    {
        $request->merge(['is_active' => $request->boolean('is_active')]);

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(array_keys(Partner::TYPES))],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($partner?->user_id)],
            'password' => [$partner ? 'nullable' : 'required', Password::min(8)],
            'address' => ['nullable', 'string', 'max:255'],
            'kabupaten' => ['required', 'string', 'max:60'],
            'accommodation_id' => ['nullable', 'required_if:type,penginapan', 'exists:accommodations,id'],
            'vehicle_info' => ['nullable', 'string', 'max:255'],
            'languages' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ], [
            'accommodation_id.required_if' => 'Mitra penginapan wajib dihubungkan ke data penginapan.',
        ], [
            'name' => 'nama usaha', 'type' => 'jenis mitra', 'phone' => 'telepon', 'accommodation_id' => 'penginapan',
            'vehicle_info' => 'info armada', 'languages' => 'bahasa',
        ]);
    }

    // Kolom tabel partners (email usaha = email login).
    private function partnerFields(array $data): array
    {
        return [
            'name' => $data['name'], 'type' => $data['type'], 'phone' => $data['phone'], 'email' => $data['email'],
            'address' => $data['address'] ?? null, 'kabupaten' => $data['kabupaten'],
            'accommodation_id' => $data['type'] === Partner::TYPE_PENGINAPAN ? $data['accommodation_id'] : null,
            'vehicle_info' => $data['type'] === Partner::TYPE_KENDARAAN ? ($data['vehicle_info'] ?? null) : null,
            'languages' => $data['type'] === Partner::TYPE_GUIDE ? ($data['languages'] ?? null) : null,
            'is_active' => $data['is_active'],
        ];
    }
}
