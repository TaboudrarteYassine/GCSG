<?php

namespace App\Mail;

use App\Models\Licence;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LicenceExpiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Licence $licence) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "⚠️ Licence Expiring Soon: {$this->licence->licence_key}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.licence-expiry',
        );
    }
}
