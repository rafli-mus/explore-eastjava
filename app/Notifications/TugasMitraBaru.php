<?php

namespace App\Notifications;

use App\Models\PartnerTask;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Dikirim ke mitra saat ada tugas baru (email + kotak masuk di panel mitra).
 */
class TugasMitraBaru extends Notification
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
        $mail = (new MailMessage)
            ->subject("Tugas baru {$this->task->order->code} · {$this->task->order->package->name}")
            ->greeting('Halo, '.$notifiable->name);

        foreach (explode("\n", $this->task->message) as $baris) {
            $mail->line($baris);
        }

        return $mail->action('Buka tugas', route('mitra.tasks.show', $this->task))
            ->line('Mohon terima atau tolak tugas ini secepatnya.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'judul' => 'Tugas baru '.$this->task->order->code,
            'pesan' => $this->task->message,
        ];
    }
}
