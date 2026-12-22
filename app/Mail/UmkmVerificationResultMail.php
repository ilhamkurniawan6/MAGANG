<?php

namespace App\Mail;

use App\Models\Umkm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UmkmVerificationResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Umkm $umkm,
        public string $status
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->status === 'verified'
                ? 'Profil UMKM berhasil diverifikasi'
                : 'Informasi hasil verifikasi profil UMKM',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.umkm-verification-result',
        );
    }
}
