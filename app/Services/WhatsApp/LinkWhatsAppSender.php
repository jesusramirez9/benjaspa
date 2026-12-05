<?php

namespace App\Services\WhatsApp;

use App\Contracts\WhatsAppSender;
use App\Notifications\Messages\WhatsAppMessage;
use Illuminate\Support\Facades\Log;

/**
 * Sin credenciales de API: registra el enlace wa.me para que el spa lo envíe
 * manualmente desde el panel (botón "Enviar recordatorio").
 */
class LinkWhatsAppSender implements WhatsAppSender
{
    public function send(WhatsAppMessage $message): bool
    {
        Log::info('Recordatorio de WhatsApp (envío manual)', [
            'to' => $message->to,
            'link' => $message->link(),
        ]);

        return true;
    }
}
