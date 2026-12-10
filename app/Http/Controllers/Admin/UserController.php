<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Kelola pengguna (khusus admin): tambah admin/wisatawan, edit, hapus.
 */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('orders')
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', 'done')], 'total_price');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create', ['user' => new User(['role' => User::ROLE_WISATAWAN])]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);

        $user = new User($validated);
        $user->role = $validated['role'];
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna '.$user->name.' berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        // Akun mitra diubah lewat menu Mitra (agar peran & data usahanya tetap utuh).
        if ($user->isMitra() && $user->partner) {
            return redirect()->route('admin.partners.edit', $user->partner);
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->isMitra() && $user->partner) {
            return redirect()->route('admin.partners.edit', $user->partner)->with('error', 'Ubah akun mitra lewat menu Mitra.');
        }

        $validated = $this->validatedData($request, $user);

        if ($user->is($request->user()) && $validated['role'] !== User::ROLE_ADMIN) {
            return back()->withInput()->with('error', 'Kamu tidak bisa menurunkan role akunmu sendiri.');
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->fill($validated);
        $user->role = $validated['role'];
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data '.$user->name.' berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        if ($user->orders()->exists()) {
            return back()->with('error', $user->name.' punya riwayat pesanan, jadi tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function validatedData(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'regex:/^(\+62|0)8[0-9]{7,12}$/'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_WISATAWAN])],
            // Saat edit, password boleh dikosongkan (tidak diganti).
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ], [
            'phone.regex' => 'Nomor HP harus diawali 08 atau +628, 10–15 digit.',
        ]);
    }
}
