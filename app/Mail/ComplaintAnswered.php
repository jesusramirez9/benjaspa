<?php

namespace App\Mail;

use App\Models\Complaint;
use App\Support\SiteSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Respuesta del proveedor a la hoja de reclamación.
 */
class ComplaintAnswered extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Complaint $complaint) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Respuesta a tu '.mb_strtolower($this->complaint->type->label()).' '.$this->complaint->code.' — '.SiteSettings::businessName(),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.complaint-answered');
    }
}
