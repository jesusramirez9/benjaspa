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
 * Constancia de la hoja de reclamación (copia para el consumidor y para el spa).
 */
class ComplaintReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Complaint $complaint) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Hoja de reclamación '.$this->complaint->code.' — '.SiteSettings::businessName(),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.complaint-received');
    }
}
