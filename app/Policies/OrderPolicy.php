<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * Aturan siapa boleh melakukan apa terhadap sebuah pesanan.
 * Laravel otomatis memakai policy ini untuk model Order (konvensi nama OrderPolicy).
 */
class OrderPolicy
{
    // Admin boleh melihat semua pesanan, wisatawan hanya miliknya sendiri.
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->canBeCancelled();
    }

    public function pay(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->canUploadPayment();
    }

    // Ulasan hanya untuk pesanan milik sendiri yang sudah selesai dan belum diulas.
    public function review(User $user, Order $order): bool
    {
        return $order->user_id === $user->id
            && $order->status === Order::STATUS_DONE
            && ! $order->review()->exists();
    }
}
