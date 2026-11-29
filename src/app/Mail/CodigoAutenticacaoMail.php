<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CodigoAutenticacaoMail extends Mailable
{
    public function __construct(
        public string $nome,
        public string $codigo
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Código de autenticação - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.codigo-autenticacao',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
