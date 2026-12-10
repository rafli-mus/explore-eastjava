<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Mitra pelaksana sebuah paket: siapa kendaraan, guide, dan penginapannya, hari ke berapa, jam berapa.
 * Data ini dipakai saat tugas otomatis dikirim ke mitra setelah pembayaran diverifikasi.
 */
class PackagePartnerController extends Controller
{
    public function update(Request $request, Package $package)
    {
        $partners = Partner::whereIn('id', collect($request->input('partners', []))->pluck('partner_id')->filter())->get()->keyBy('id');

        $data = $request->validate([
            'partners' => ['array'],
            'partners.*.partner_id' => ['required', 'exists:partners,id'],
            'partners.*.role' => ['required', Rule::in(array_keys(Partner::TYPES))],
            'partners.*.day' => ['required', 'integer', 'min:1', 'max:'.$package->duration_days],
            'partners.*.time' => ['required', 'date_format:H:i'],
            'partners.*.location' => ['nullable', 'string', 'max:150'],
            'partners.*.nights' => ['nullable', 'integer', 'min:0', 'max:'.max(1, $package->duration_nights)],
            'partners.*.instructions' => ['nullable', 'string', 'max:255'],
        ], [], [
            'partners.*.partner_id' => 'mitra', 'partners.*.role' => 'peran', 'partners.*.day' => 'hari',
            'partners.*.time' => 'jam', 'partners.*.location' => 'lokasi', 'partners.*.nights' => 'malam',
        ]);

        // Peran harus sama dengan jenis mitra (guide tidak bisa dipasang sebagai kendaraan).
        validator($data)->after(function (Validator $v) use ($data, $partners) {
            foreach ($data['partners'] ?? [] as $i => $row) {
                $partner = $partners[$row['partner_id']] ?? null;
                if ($partner && $partner->type !== $row['role']) {
                    $v->errors()->add("partners.$i.role", "{$partner->name} adalah mitra {$partner->typeLabel()}, bukan ".Partner::TYPES[$row['role']].'.');
                }
            }
        })->validate();

        DB::transaction(function () use ($package, $data) {
            // Sinkron: hapus semua lalu tulis ulang. Tugas lama tetap aman (package_partner_id jadi null).
            $package->partnerAssignments()->delete();
            foreach ($data['partners'] ?? [] as $row) {
                $package->partnerAssignments()->create([
                    'partner_id' => $row['partner_id'],
                    'role' => $row['role'],
                    'day' => $row['day'],
                    'time' => $row['time'],
                    'location' => $row['location'] ?? null,
                    'nights' => $row['role'] === Partner::TYPE_PENGINAPAN ? max(1, (int) ($row['nights'] ?? 1)) : 0,
                    'instructions' => $row['instructions'] ?? null,
                ]);
            }
        });

        return back()->with('success', 'Mitra pelaksana '.$package->name.' disimpan.');
    }
}
