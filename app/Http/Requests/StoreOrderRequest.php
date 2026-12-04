<?php

namespace App\Http\Requests;

use App\Models\Package;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi server untuk form pemesanan paket wisata.
 * Jumlah peserta dicek terhadap batas minimal/maksimal paket yang dipilih.
 */
class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'package_id' => ['required', Rule::exists('packages', 'id')->where('is_active', true)],
            'travel_date' => ['required', 'date_format:Y-m-d',
                'after_or_equal:'.today()->addDays(config('wisata.min_days_before'))->toDateString(),
                'before_or_equal:'.today()->addDays(config('wisata.max_days_ahead'))->toDateString()],
            'pax' => ['required', 'integer', 'min:1', 'max:50'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['integer', Rule::exists('addons', 'id')->where('is_active', true)],
            'contact_name' => ['required', 'string', 'max:100'],
            'contact_phone' => ['required', 'regex:/^(\+62|0)8[0-9]{7,12}$/'],
            'pickup_point' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'travel_date.after_or_equal' => 'Pemesanan paling cepat H-'.config('wisata.min_days_before').' sebelum keberangkatan.',
            'travel_date.before_or_equal' => 'Pemesanan paling jauh '.config('wisata.max_days_ahead').' hari ke depan.',
            'contact_phone.regex' => 'Nomor HP harus diawali 08 atau +628, 10–15 digit.',
            'package_id.exists' => 'Paket tidak ditemukan atau sedang tidak tersedia.',
        ];
    }

    public function attributes(): array
    {
        return [
            'package_id' => 'paket',
            'travel_date' => 'tanggal berangkat',
            'pax' => 'jumlah peserta',
            'addons.*' => 'layanan tambahan',
            'contact_name' => 'nama kontak',
            'contact_phone' => 'nomor HP',
            'pickup_point' => 'titik jemput',
            'notes' => 'catatan',
        ];
    }

    /**
     * Cek jumlah peserta sesuai batas paket (butuh data paket dari database).
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $package = $this->package();
                $pax = $this->integer('pax');

                if ($pax < $package->min_pax || $pax > $package->max_pax) {
                    $validator->errors()->add('pax', "Paket ini untuk {$package->min_pax}–{$package->max_pax} peserta.");
                }
            },
        ];
    }

    public function package(): Package
    {
        return Package::findOrFail($this->integer('package_id'));
    }
}
