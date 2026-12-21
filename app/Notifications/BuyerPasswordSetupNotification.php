<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuyerPasswordSetupNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $token
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('buyer.password.setup', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
        $expiresInMinutes = config('auth.passwords.users.expire', 60);

        return (new MailMessage())
            ->subject('Atur password akun KADIN Digital Hub')
            ->greeting("Halo {$notifiable->nama},")
            ->line('Akun Buyer Anda telah dibuat oleh Admin KADIN.')
            ->line('Gunakan tombol di bawah untuk menetapkan password sebelum masuk.')
            ->action('Atur Password', $url)
            ->line("Link ini hanya berlaku selama {$expiresInMinutes} menit dan hanya dapat digunakan satu kali.");
    }
}
