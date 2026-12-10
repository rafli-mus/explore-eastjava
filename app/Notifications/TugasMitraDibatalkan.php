<?php

namespace App\Notifications;

use App\Models\PartnerTask;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Dikirim ke mitra saat pesanan dibatalkan sehingga tugasnya tidak jadi.
 */
class TugasMitraDibatalkan extends Notification
{
    use Queueable;

    public function __construct(public PartnerTask $task) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->task->loadMissing('order.package');

        return (new MailMessage)
            ->subject("Tugas dibatalkan {$this->task->order->code}")
            ->greeting('Halo, '.$notifiable->name)
            ->line("Pesanan {$this->task->order->code} ({$this->task->order->package->name}) dibatalkan.")
            ->line('Tugas pada '.$this->task->starts_at->locale('id')->translatedFormat('l, j M Y H.i').' tidak perlu dijalankan.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'judul' => 'Tugas dibatalkan '.$this->task->order->code,
            'pesan' => 'Pesanan dibatalkan. Tugas tidak perlu dijalankan.',
        ];
    }
}
