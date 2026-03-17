<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TwoFactorEnableMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $confirmUrl,
        public string $userName
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Подтверждение включения двухфакторной аутентификации');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.2fa-enable');
    }
}
