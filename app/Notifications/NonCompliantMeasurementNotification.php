<?php

namespace App\Notifications;

use App\Models\Measurement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NonCompliantMeasurementNotification extends Notification
{
    use Queueable;

    public function __construct(public Measurement $measurement) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'measurement_id' => $this->measurement->id,
            'room_id'        => $this->measurement->room_id,
            'violations'     => array_keys($this->measurement->violations ?? []),
            'measured_at'    => $this->measurement->measured_at?->toIso8601String(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Peringatan Pengukuran TMS')
            ->line('Terdapat hasil pengukuran Tidak Memenuhi Syarat (TMS) yang menunggu verifikasi.')
            ->action('Lihat Pengukuran', route('measurements.show', $this->measurement));
    }
}
