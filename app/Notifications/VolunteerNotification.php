<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VolunteerNotification extends Notification
{
    use Queueable;

    /**
     * @param  array<string, string|null>  $meta
     */
    public function __construct(
        public readonly string $title,
        public readonly string $message,
        public readonly string $category,
        public readonly string $actionUrl,
        public readonly string $actionLabel = 'Lihat Detail',
        public readonly array $meta = [],
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'category' => $this->category,
            'action_url' => $this->actionUrl,
            'action_label' => $this->actionLabel,
            'meta' => array_filter($this->meta, fn ($value): bool => $value !== null && $value !== ''),
        ];
    }
}
