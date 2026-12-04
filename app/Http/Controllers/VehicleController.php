<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

/**
 * Halaman sewa mobil + driver (publik). Pemesanan lewat form kontak.
 */
class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::active();

        if ($request->filled('tipe')) {
            $query->where('type', $request->input('tipe'));
        }

        if ($request->filled('kapasitas')) {
            $query->where('capacity', '>=', (int) $request->input('kapasitas'));
        }

        return view('sewa.index', [
            'vehicles' => $query->orderBy('price_per_day')->get(),
            'types' => Vehicle::TYPES,
        ]);
    }
}
