<?php

namespace App\Services\WhatsApp;

use App\Contracts\WhatsAppSender;
use App\Notifications\Messages\WhatsAppMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * WhatsApp Cloud API (Meta). Nota: los mensajes iniciados por la empresa fuera
 * de la ventana de 24 h requieren una plantilla aprobada por Meta.
 */
class MetaCloudWhatsAppSender implements WhatsAppSender
{
    public function __construct(
        private string $token,
        private string $phoneNumberId,
        private string $version = 'v21.0',
    ) {}

    public function send(WhatsAppMessage $message): bool
    {
        $response = Http::withToken($this->token)
            ->acceptJson()
            ->post("https://graph.facebook.com/{$this->version}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $message->to,
                'type' => 'text',
                'text' => ['preview_url' => false, 'body' => $message->text],
            ]);

        if ($response->failed()) {
            Log::warning('WhatsApp Cloud API: no se pudo enviar', ['to' => $message->to, 'status' => $response->status()]);

            return false;
        }

        return true;
    }
}
