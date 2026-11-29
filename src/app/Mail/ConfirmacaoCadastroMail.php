<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ConfirmacaoCadastroMail extends Mailable
{
    public function __construct(
        public string $nome,
        public string $urlConfirmacao
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Confirmação de cadastro - ' . config('app.name'),);
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.confirmacao-cadastro',);
    }

    public function attachments(): array
    {
        return [];
    }
}
