<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Halaman kontak + FAQ. Form-nya juga dipakai untuk minta sewa mobil / trip custom.
 */
class ContactController extends Controller
{
    public function show(Request $request)
    {
        return view('kontak', [
            'vehicles' => Vehicle::active()->orderBy('price_per_day')->get(['id', 'name', 'capacity']),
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
            'vehicle_id' => ['nullable', 'required_if:subject,sewa', Rule::exists('vehicles', 'id')->where('is_active', true)],
            'date_needed' => ['nullable', 'required_if:subject,sewa', 'date', 'after_or_equal:today'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'phone.regex' => 'Nomor HP harus diawali 08 atau +628, 10–15 digit.',
            'vehicle_id.required_if' => 'Pilih mobil yang ingin disewa.',
            'date_needed.required_if' => 'Isi tanggal sewa.',
        ], [
            'name' => 'nama', 'phone' => 'no. WhatsApp', 'subject' => 'keperluan', 'body' => 'pesan', 'date_needed' => 'tanggal',
        ]);

        Message::create($validated);

        return redirect()->to(route('kontak').'#form')->with('success', 'Pesan terkirim! Tim kami akan menghubungi lewat WhatsApp maksimal 1×24 jam.');
    }
}
