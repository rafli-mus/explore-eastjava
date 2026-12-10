<?php

namespace App\Policies;

use App\Models\PartnerTask;
use App\Models\User;

/**
 * Hak akses tugas mitra: mitra hanya boleh melihat & mengubah tugas miliknya sendiri.
 */
class PartnerTaskPolicy
{
    public function view(User $user, PartnerTask $task): bool
    {
        return $user->isMitra() && $user->partner?->id === $task->partner_id;
    }

    // Terima / tolak hanya untuk tugas yang masih "baru".
    public function respond(User $user, PartnerTask $task): bool
    {
        return $this->view($user, $task) && $task->status === PartnerTask::STATUS_BARU;
    }

    // Tandai selesai: sudah diterima dan waktu tugas sudah tiba.
    public function complete(User $user, PartnerTask $task): bool
    {
        return $this->view($user, $task)
            && $task->status === PartnerTask::STATUS_DITERIMA
            && $task->starts_at->lte(now());
    }
}
