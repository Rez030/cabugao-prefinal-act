<?php

namespace App\Notifications;

use Illuminate\Bus\Batchable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OtpCodeNotification extends Notification
{
    use Batchable;

    protected $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Your Verification Code — InnKeep')
            ->view('emails.otp-code', [
                'code' => $this->code,
                'notifiable' => $notifiable,
            ]);
    }
}
