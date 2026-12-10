<?php

namespace App\Notifications;

use App\Models\PartnerTask;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Dikirim ke admin saat mitra menolak tugas, supaya admin segera mengalihkan ke mitra lain.
 */
class TugasDitolakMitra extends Notification
{
    use Queueable;

    public function __construct(public PartnerTask $task) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->task->loadMissing('order', 'partner');

        return (new MailMessage)
            ->subject("Tugas {$this->task->order->code} ditolak {$this->task->partner->name}")
            ->line("Alasan: {$this->task->partner_note}")
            ->action('Alihkan ke mitra lain', route('orders.show', $this->task->order));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'judul' => "Tugas {$this->task->order->code} ditolak {$this->task->partner->name}",
            'pesan' => (string) $this->task->partner_note,
        ];
    }
}
