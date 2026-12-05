<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Halaman kontak + FAQ. Form-nya juga dipakai untuk minta trip custom.
 */
class ContactController extends Controller
{
    public function show(Request $request)
    {
        return view('kontak', [
            'subjects' => Message::SUBJECTS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+62|0)8[0-9]{7,12}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', Rule::in(array_keys(Message::SUBJECTS))],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'phone.regex' => 'Nomor HP harus diawali 08 atau +628, 10–15 digit.',
        ], [
            'name' => 'nama', 'phone' => 'no. WhatsApp', 'subject' => 'keperluan', 'body' => 'pesan',
        ]);

        Message::create($validated);

        return redirect()->to(route('kontak').'#form')->with('success', 'Pesan terkirim! Tim kami akan menghubungi lewat WhatsApp maksimal 1×24 jam.');
    }
}
