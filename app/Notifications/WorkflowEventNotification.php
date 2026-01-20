<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkflowEventNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly array $payload
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage())
            ->subject($this->payload['title'] ?? 'Notification workflow')
            ->line($this->payload['message'] ?? 'Une action est requise.')
            ->line('Objet : '.($this->payload['objet'] ?? 'Non specifie'))
            ->line('Etape : '.($this->payload['etat'] ?? 'Non specifie'))
            ->line('Action attendue : '.($this->payload['action'] ?? 'Non specifie'));

        if (!empty($this->payload['date_limite'])) {
            $message->line('Date limite : '.$this->payload['date_limite']);
        }

        if (!empty($this->payload['lien'])) {
            $message->action('Acceder a la donnee', $this->payload['lien']);
        }

        return $message;
    }

    public function toDatabase(object $notifiable): array
    {
        return $this->payload;
    }
}
