<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly ContactMessage $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $adminUrl = route('admin.messages.show', $this->message);

        return (new MailMessage)
            ->subject('[NovaVolt] New Contact Message from ' . $this->message->name)
            ->greeting('New enquiry received!')
            ->line('**From:** ' . $this->message->name . ($this->message->company ? ' (' . $this->message->company . ')' : ''))
            ->line('**Email:** ' . $this->message->email)
            ->line('**Phone:** ' . ($this->message->phone ?? 'Not provided'))
            ->line('**Service Needed:** ' . ($this->message->service ?? 'Not specified'))
            ->line('---')
            ->line($this->message->message)
            ->action('View in Dashboard', $adminUrl)
            ->salutation('NovaVolt Admin System');
    }
}
