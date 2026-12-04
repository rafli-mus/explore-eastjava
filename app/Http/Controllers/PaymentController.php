<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Wisatawan meng-upload bukti transfer untuk pesanan miliknya.
 * Nominal dihitung di server (bukan dari input) supaya tidak bisa dimanipulasi.
 */
class PaymentController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $order->load('payments');
        $this->authorize('pay', $order);

        // Pembayaran pertama boleh DP atau langsung lunas; pembayaran berikutnya pasti pelunasan.
        $allowedTypes = $order->paidAmount() > 0 ? ['pelunasan'] : ['dp', 'lunas'];

        $validated = $request->validate([
            'type' => ['required', Rule::in($allowedTypes)],
            'proof_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [], [
            'type' => 'jenis pembayaran',
            'proof_photo' => 'bukti transfer',
        ]);

        $order->payments()->create([
            'type' => $validated['type'],
            'amount' => $validated['type'] === 'dp' ? $order->minimumDp() : $order->remainingAmount(),
            'proof_photo' => $request->file('proof_photo')->store('bukti-bayar', 'public'),
            'status' => Payment::STATUS_PENDING,
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran terkirim. Tunggu verifikasi admin.');
    }
}
