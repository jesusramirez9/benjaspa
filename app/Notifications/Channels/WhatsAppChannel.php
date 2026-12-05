<?php

namespace App\Notifications\Channels;

use App\Contracts\WhatsAppSender;
use App\Notifications\Messages\WhatsAppMessage;
use Illuminate\Notifications\Notification;

/**
 * Canal de notificaciones de WhatsApp. El proveedor real se resuelve por el
 * contrato WhatsAppSender (ver AppServiceProvider y config/benya.php).
 */
class WhatsAppChannel
{
    public function __construct(private WhatsAppSender $sender) {}

    public function send(object $notifiable, Notification $notification): bool
    {
        if (! method_exists($notification, 'toWhatsApp')) {
            return false;
        }

        /** @var WhatsAppMessage|null $message */
        $message = $notification->toWhatsApp($notifiable);

        if (! $message || $message->to === '') {
            return false;
        }

        return $this->sender->send($message);
    }
}
