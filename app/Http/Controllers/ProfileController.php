<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Profil akun yang sedang login: ubah data diri, foto, dan password.
 */
class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['required', 'regex:/^(\+62|0)8[0-9]{7,12}$/'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'remove_avatar' => ['nullable', 'boolean'],
        ], [
            'phone.regex' => 'Nomor HP harus diawali 08 atau +628, 10–15 digit.',
        ], [
            'avatar' => 'foto profil',
        ]);

        $fotoLama = $user->avatar;

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatar', 'public');
        } elseif ($request->boolean('remove_avatar')) {
            $validated['avatar'] = null;
        } else {
            unset($validated['avatar']);
        }
        unset($validated['remove_avatar']);

        $user->update($validated);

        if ($fotoLama && $fotoLama !== $user->avatar) {
            Storage::disk('public')->delete($fotoLama);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8), 'different:current_password'],
        ], [
            'current_password.current_password' => 'Password lama salah.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ], [
            'current_password' => 'password lama',
            'password' => 'password baru',
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}
