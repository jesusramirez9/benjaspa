<?php

namespace App\Notifications\Messages;

use App\Support\WhatsAppLink;

final readonly class WhatsAppMessage
{
    public function __construct(
        public string $to,
        public string $text,
    ) {}

    /**
     * Enlace wa.me equivalente (para enviarlo manualmente).
     */
    public function link(): string
    {
        return WhatsAppLink::to($this->to, $this->text);
    }
}
