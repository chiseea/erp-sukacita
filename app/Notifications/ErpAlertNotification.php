<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ErpAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $key,
        public string $title,
        public string $message,
        public string $severity = 'info',
        public ?string $url = null
    ) {}

    /**
     * Channel pengiriman notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan ke tabel notifications.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'key' => $this->key,
            'title' => $this->title,
            'message' => $this->message,
            'severity' => $this->severity,
            'url' => $this->url,
        ];
    }
}
