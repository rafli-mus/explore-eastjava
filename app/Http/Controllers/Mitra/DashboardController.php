<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Dashboard panel mitra (sementara; diisi lengkap di tahap panel mitra).
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        return response('Panel mitra');
    }
}
