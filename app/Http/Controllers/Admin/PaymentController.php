<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\TaskDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Verifikasi pembayaran oleh admin.
 * Pembayaran pertama yang diverifikasi mengubah pesanan menjadi "confirmed".
 */
class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['order.user', 'order.package', 'verifier']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->whereHas('order', function ($o) use ($q) {
                $o->where('code', 'like', "%{$q}%")
                    ->orWhere('contact_name', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        $status = $request->input('status', Payment::STATUS_PENDING);
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        return view('admin.payments.index', [
            'payments' => $query->latest()->paginate(10)->withQueryString(),
            'status' => $status,
            'types' => Payment::TYPES,
        ]);
    }

    public function verify(Request $request, Payment $payment, TaskDispatcher $dispatcher)
    {
        if ($payment->status !== Payment::STATUS_PENDING) {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        if ($payment->order->status === Order::STATUS_CANCELLED) {
            return back()->with('error', 'Pesanan sudah dibatalkan. Tolak pembayaran ini dan lakukan refund manual.');
        }

        $hasil = null;

        DB::transaction(function () use ($request, $payment, $dispatcher, &$hasil) {
            $payment->update([
                'status' => Payment::STATUS_VERIFIED,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'admin_note' => $request->input('admin_note'),
            ]);

            // Pembayaran pertama: pesanan dikonfirmasi dan tugas otomatis dikirim ke mitra.
            if ($payment->order->status === Order::STATUS_PENDING) {
                $payment->order->update(['status' => Order::STATUS_CONFIRMED]);
                $hasil = $dispatcher->dispatch($payment->order);
            }
        });

        $redirect = back()->with('success', 'Pembayaran '.$payment->order->code.' diverifikasi.'
            .($hasil && $hasil->created > 0 ? " Tugas terkirim ke {$hasil->created} mitra." : ''));

        return $hasil?->warning() ? $redirect->with('warning', $hasil->warning()) : $redirect;
    }

    public function reject(Request $request, Payment $payment)
    {
        if ($payment->status !== Payment::STATUS_PENDING) {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:255'],
        ], [], ['admin_note' => 'alasan penolakan']);

        $payment->update([
            'status' => Payment::STATUS_REJECTED,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'admin_note' => $validated['admin_note'],
        ]);

        return back()->with('success', 'Pembayaran '.$payment->order->code.' ditolak.');
    }
}
