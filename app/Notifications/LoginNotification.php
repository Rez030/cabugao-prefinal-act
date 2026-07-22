<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LoginNotification extends Notification
{
    use Queueable;

    protected string $ipAddress;
    protected string $loginTime;

    public function __construct()
    {
        $this->ipAddress = request()->ip() ?? 'Unknown';
        $this->loginTime = now()->setTimezone(config('app.timezone'))->format('F j, Y \a\t g:i A T');
    }

    /**
     * Deliver via mail only (no database needed for login alerts).
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the login alert email.
     */
    public function toMail($notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Login Detected — InnKeep')
            ->view('emails.login-alert', [
                'notifiable' => $notifiable,
                'ipAddress' => $this->ipAddress,
                'loginTime' => $this->loginTime,
            ]);
    }
}
