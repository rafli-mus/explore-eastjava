<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\PartnerTask;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Dashboard mitra: tugas hari ini dan tugas mendatang.
 * Tugas dikelompokkan per keberangkatan (tanggal + jam + paket), jadi open trip
 * dengan banyak pesanan tampil sebagai satu keberangkatan berisi beberapa rombongan.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $partner = $request->user()->partner;
        abort_unless($partner, 403, 'Akun mitra belum terhubung ke data usaha.');

        $aktif = $partner->tasks()->with('order.package')
            ->whereIn('status', [PartnerTask::STATUS_BARU, PartnerTask::STATUS_DITERIMA])
            ->where('starts_at', '>=', today())
            ->orderBy('starts_at')->get();

        return view('mitra.dashboard', [
            'partner' => $partner,
            'hariIni' => self::kelompokkan($aktif->filter(fn ($t) => $t->starts_at->isToday())),
            'mendatang' => self::kelompokkan($aktif->reject(fn ($t) => $t->starts_at->isToday())),
            'jumlahBaru' => $aktif->where('status', PartnerTask::STATUS_BARU)->count(),
            'selesaiBulanIni' => $partner->tasks()->where('status', PartnerTask::STATUS_SELESAI)
                ->whereBetween('starts_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
        ]);
    }

    /**
     * Kelompokkan tugas per keberangkatan.
     * Hasil: [['starts_at', 'package', 'role', 'pax', 'tasks'], ...]
     */
    public static function kelompokkan(Collection $tasks): Collection
    {
        return $tasks->groupBy(fn ($t) => $t->starts_at->format('Y-m-d H:i').'|'.$t->order->package_id)
            ->map(fn (Collection $grup) => [
                'starts_at' => $grup->first()->starts_at,
                'package' => $grup->first()->order->package,
                'role' => $grup->first()->role,
                'pax' => $grup->sum('pax'),
                'tasks' => $grup->values(),
            ])->values();
    }
}
