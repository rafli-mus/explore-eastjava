<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Wisatawan memberi rating & ulasan untuk paket yang sudah selesai dijalani.
 */
class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $this->authorize('review', $order);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
        ], [
            'comment' => 'ulasan',
        ]);

        $order->review()->create($validated + [
            'user_id' => $order->user_id,
            'package_id' => $order->package_id,
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Terima kasih! Ulasanmu sudah tersimpan.');
    }
}
