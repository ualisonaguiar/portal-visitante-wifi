<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RecuperacaoSenhaMail extends Mailable
{
    public function __construct(
        public string $nome,
        public string $urlRecuperacao
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recuperação de senha - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.recuperacao-senha',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
