<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Partner;
use App\Models\PartnerTask;
use App\Notifications\TugasMitraBaru;
use App\Notifications\TugasMitraDibatalkan;
use Illuminate\Support\Facades\DB;

/**
 * Mengatur tugas mitra untuk sebuah pesanan.
 *
 * Alur:
 * 1. Admin memverifikasi pembayaran pertama -> pesanan "confirmed" -> dispatch().
 * 2. Untuk setiap mitra pelaksana paket dibuat satu tugas berisi pesan sesuai perannya.
 * 3. Notifikasi (email + kotak masuk) dikirim setelah transaksi database berhasil.
 */
class TaskDispatcher
{
    public function dispatch(Order $order): DispatchResult
    {
        $order->loadMissing('package.partnerAssignments.partner.user');
        $assignments = $order->package->partnerAssignments;

        if ($assignments->isEmpty()) {
            return new DispatchResult(0, 0, true);
        }

        $created = 0;
        $skipped = 0;

        foreach ($assignments as $a) {
            if (! $a->partner->is_active) {
                $skipped++;

                continue;
            }

            // firstOrCreate: verifikasi berikutnya (pelunasan) tidak membuat tugas dobel.
            $task = PartnerTask::firstOrCreate(
                ['order_id' => $order->id, 'package_partner_id' => $a->id],
                [
                    'partner_id' => $a->partner_id,
                    'role' => $a->role,
                    'starts_at' => TaskMessage::startsAt($order, $a),
                    'ends_at' => TaskMessage::endsAt($order, $a),
                    'location' => TaskMessage::location($order, $a),
                    'pax' => $order->pax,
                    'contact_name' => $order->contact_name,
                    'contact_phone' => $order->contact_phone,
                    'pickup_point' => $order->pickup_point,
                    'message' => TaskMessage::build($order, $a),
                    'status' => PartnerTask::STATUS_BARU,
                ],
            );

            if ($task->wasRecentlyCreated) {
                $created++;
                $this->kirimSetelahCommit($a->partner, new TugasMitraBaru($task));
            }
        }

        return new DispatchResult($created, $skipped, false);
    }

    // Batalkan semua tugas yang masih berjalan, lalu beri tahu mitranya.
    public function cancel(Order $order): int
    {
        $tasks = $order->partnerTasks()->with('partner.user')
            ->whereIn('status', [PartnerTask::STATUS_BARU, PartnerTask::STATUS_DITERIMA])->get();

        foreach ($tasks as $task) {
            $task->update(['status' => PartnerTask::STATUS_DIBATALKAN]);
            $this->kirimSetelahCommit($task->partner, new TugasMitraDibatalkan($task));
        }

        return $tasks->count();
    }

    // Alihkan tugas yang ditolak ke mitra lain (tipe sama). Tugas lama tetap tersimpan sebagai riwayat.
    public function reassign(PartnerTask $old, Partner $new): PartnerTask
    {
        $order = $old->order;
        $message = $old->assignment
            ? TaskMessage::build($order, $old->assignment)
            : $old->message;

        $task = PartnerTask::create([
            'order_id' => $old->order_id,
            'partner_id' => $new->id,
            'package_partner_id' => null,
            'role' => $old->role,
            'starts_at' => $old->starts_at,
            'ends_at' => $old->ends_at,
            'location' => $old->location,
            'pax' => $old->pax,
            'contact_name' => $old->contact_name,
            'contact_phone' => $old->contact_phone,
            'pickup_point' => $old->pickup_point,
            'message' => $message,
            'status' => PartnerTask::STATUS_BARU,
        ]);

        $this->kirimSetelahCommit($new, new TugasMitraBaru($task));

        return $task;
    }

    private function kirimSetelahCommit(Partner $partner, $notification): void
    {
        $user = $partner->user;
        DB::afterCommit(fn () => $user?->notify($notification));
    }
}
