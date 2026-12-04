<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Laporan pendapatan dari pembayaran yang sudah diverifikasi.
 * Filter rentang tanggal & paket, lalu bisa diekspor ke CSV (dibuka di Excel).
 */
class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->period($request);
        $base = $this->baseQuery($request, $from, $to);

        $payments = (clone $base)->with(['order.user', 'order.package', 'verifier'])
            ->latest('verified_at')->paginate(15)->withQueryString();

        $summary = [
            'revenue' => (int) (clone $base)->sum('amount'),
            'transactions' => (clone $base)->count(),
            'orders' => (clone $base)->distinct()->count('order_id'),
        ];

        // Pendapatan per paket pada periode yang sama.
        $perPackage = Package::query()
            ->when($request->filled('package_id'), fn ($q) => $q->whereKey($request->input('package_id')))
            ->get()
            ->map(function (Package $package) use ($from, $to) {
                $package->revenue = (int) Payment::where('status', Payment::STATUS_VERIFIED)
                    ->whereBetween('verified_at', [$from, $to])
                    ->whereHas('order', fn ($o) => $o->where('package_id', $package->id))
                    ->sum('amount');

                return $package;
            })
            ->filter(fn ($p) => $p->revenue > 0)
            ->sortByDesc('revenue')->values();

        $packages = Package::orderBy('name')->get(['id', 'name']);

        return view('admin.reports.index', compact('payments', 'summary', 'perPackage', 'packages', 'from', 'to'));
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->period($request);

        $rows = $this->baseQuery($request, $from, $to)
            ->with(['order.user', 'order.package'])
            ->orderBy('verified_at')->get();

        $filename = 'laporan-pendapatan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar
            fputcsv($out, ['Tanggal Verifikasi', 'Kode Pesanan', 'Pemesan', 'Paket', 'Tanggal Berangkat', 'Peserta', 'Jenis', 'Nominal'], ';');

            foreach ($rows as $p) {
                fputcsv($out, [
                    $p->verified_at->format('d/m/Y H:i'),
                    $p->order->code,
                    $p->order->contact_name,
                    $p->order->package->name,
                    $p->order->travel_date->format('d/m/Y'),
                    $p->order->pax,
                    $p->typeLabel(),
                    $p->amount,
                ], ';');
            }

            fputcsv($out, ['', '', '', '', '', '', 'TOTAL', $rows->sum('amount')], ';');
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function period(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ], ['to.after_or_equal' => 'Tanggal akhir harus setelah tanggal awal.']);

        $from = $request->filled('from') ? Carbon::parse($request->input('from'))->startOfDay() : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->input('to'))->endOfDay() : now()->endOfDay();

        return [$from, $to];
    }

    private function baseQuery(Request $request, Carbon $from, Carbon $to): Builder
    {
        return Payment::query()
            ->where('status', Payment::STATUS_VERIFIED)
            ->whereBetween('verified_at', [$from, $to])
            ->when($request->filled('package_id'), fn ($q) => $q->whereHas(
                'order', fn ($o) => $o->where('package_id', $request->input('package_id'))
            ));
    }
}
