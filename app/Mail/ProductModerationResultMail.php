<?php

namespace App\Mail;

use App\Models\Produk;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProductModerationResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Produk $produk
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->produk->status === 'disetujui'
                ? 'Produk Anda telah disetujui'
                : 'Informasi hasil moderasi produk',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.product-moderation-result',
        );
    }
}
