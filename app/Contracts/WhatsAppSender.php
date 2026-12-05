<?php

namespace App\Contracts;

use App\Notifications\Messages\WhatsAppMessage;

interface WhatsAppSender
{
    /**
     * Envía el mensaje. Devuelve true si se entregó al proveedor.
     */
    public function send(WhatsAppMessage $message): bool;
}
