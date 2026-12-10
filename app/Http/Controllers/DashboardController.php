<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Order;
use App\Models\Package;
use App\Models\PartnerTask;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->isMitra()) {
            return redirect()->route('mitra.dashboard');
        }

        return $request->user()->isAdmin()
            ? $this->admin()
            : $this->wisatawan($request);
    }

    private function admin()
    {
        $revenue = fn ($from, $to) => (int) Payment::where('status', Payment::STATUS_VERIFIED)->whereBetween('verified_at', [$from, $to])->sum('amount');

        $thisMonth = $revenue(now()->startOfMonth(), now()->endOfMonth());
        $lastMonth = $revenue(now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth());

        $stats = [
            'revenue_month' => $thisMonth,
            'revenue_growth' => $lastMonth > 0 ? (int) round(($thisMonth - $lastMonth) / $lastMonth * 100) : null,
            'upcoming' => Order::where('status', Order::STATUS_CONFIRMED)->whereDate('travel_date', '>=', today())->count(),
            'pending_payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'travelers_month' => (int) Order::active()->whereBetween('travel_date', [now()->startOfMonth(), now()->endOfMonth()])->sum('pax'),
            'destinations' => Destination::active()->count(),
        ];

        // Keberangkatan 7 hari ke depan.
        $departures = Order::with(['package', 'user'])
            ->where('status', Order::STATUS_CONFIRMED)
            ->whereBetween('travel_date', [today(), today()->addDays(7)])
            ->orderBy('travel_date')->get();

        // Paket terlaris (jumlah pesanan tidak batal).
        $topPackages = Package::withCount(['orders' => fn ($q) => $q->active()])
            ->orderByDesc('orders_count')->take(5)->get();

        $latestPayments = Payment::with('order.user')
            ->where('status', Payment::STATUS_PENDING)->latest()->take(5)->get();

        $charts = [
            'revenue' => $this->revenueLastMonths(6),
            'packages' => [
                'labels' => $topPackages->pluck('name')->map(fn ($n) => mb_strimwidth($n, 0, 24, '…'))->all(),
                'data' => $topPackages->pluck('orders_count')->all(),
            ],
            'orders' => $this->ordersLastDays(30),
        ];

        // Tugas mitra yang ditolak, atau belum direspons lebih dari 24 jam.
        $tugasBermasalah = PartnerTask::with(['order', 'partner'])
            ->where(fn ($q) => $q->where('status', PartnerTask::STATUS_DITOLAK)
                ->orWhere(fn ($q) => $q->where('status', PartnerTask::STATUS_BARU)->where('created_at', '<', now()->subDay())))
            ->whereHas('order', fn ($q) => $q->where('status', Order::STATUS_CONFIRMED))
            // Tugas ditolak yang sudah dialihkan (ada tugas aktif dengan peran sama) tidak ditampilkan lagi.
            ->whereNot(fn ($q) => $q->where('status', PartnerTask::STATUS_DITOLAK)->whereExists(fn ($e) => $e->selectRaw('1')
                ->from('partner_tasks as pengganti')
                ->whereColumn('pengganti.order_id', 'partner_tasks.order_id')
                ->whereColumn('pengganti.role', 'partner_tasks.role')
                ->whereIn('pengganti.status', [PartnerTask::STATUS_BARU, PartnerTask::STATUS_DITERIMA, PartnerTask::STATUS_SELESAI])))
            ->orderBy('starts_at')->take(8)->get();

        return view('dashboard.admin', compact('stats', 'departures', 'topPackages', 'latestPayments', 'charts', 'tugasBermasalah'));
    }

    // Pendapatan per bulan; dikelompokkan di PHP agar jalan di MySQL maupun SQLite.
    private function revenueLastMonths(int $months): array
    {
        $start = now()->subMonthsNoOverflow($months - 1)->startOfMonth();

        $totals = Payment::where('status', Payment::STATUS_VERIFIED)->where('verified_at', '>=', $start)
            ->get(['amount', 'verified_at'])
            ->groupBy(fn ($p) => $p->verified_at->format('Y-m'))
            ->map->sum('amount');

        $labels = $data = [];
        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonthsNoOverflow($i);
            $labels[] = $month->translatedFormat('M Y');
            $data[] = (int) ($totals[$month->format('Y-m')] ?? 0);
        }

        return compact('labels', 'data');
    }

    // Jumlah pesanan baru per hari (berdasarkan tanggal dibuat).
    private function ordersLastDays(int $days): array
    {
        $start = today()->subDays($days - 1);
        $counts = Order::where('created_at', '>=', $start)->get(['created_at'])
            ->countBy(fn ($o) => $o->created_at->toDateString());

        $labels = $data = [];
        for ($i = 0; $i < $days; $i++) {
            $day = $start->copy()->addDays($i);
            $labels[] = $day->translatedFormat('j M');
            $data[] = $counts[$day->toDateString()] ?? 0;
        }

        return compact('labels', 'data');
    }

    private function wisatawan(Request $request)
    {
        $user = $request->user();

        $stats = [
            'total' => $user->orders()->count(),
            'upcoming' => $user->orders()->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])->whereDate('travel_date', '>=', today())->count(),
            'done' => $user->orders()->where('status', Order::STATUS_DONE)->count(),
            'unpaid' => $user->orders()->where('status', Order::STATUS_PENDING)->count(),
        ];

        $upcoming = $user->orders()->with(['package.destinations', 'payments'])
            ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])
            ->whereDate('travel_date', '>=', today())
            ->orderBy('travel_date')->take(5)->get();

        $toReview = $user->orders()->with('package')->where('status', Order::STATUS_DONE)
            ->doesntHave('review')->latest('travel_date')->take(3)->get();

        // Destinasi unik yang sudah dikunjungi lewat paket yang selesai.
        $visited = Destination::whereHas('packages.orders', fn ($q) => $q->where('user_id', $user->id)->where('status', Order::STATUS_DONE))->get();

        $recommended = Package::active()->with('destinations')
            ->whereNotIn('id', $user->orders()->pluck('package_id'))
            ->orderByDesc('is_featured')->take(3)->get();

        return view('dashboard.wisatawan', compact('stats', 'upcoming', 'toReview', 'visited', 'recommended'));
    }
}
