<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingRejectedNotification extends Notification
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Declined — Room ' . $this->booking->room_number)
            ->view('emails.booking-rejected', [
                'booking' => $this->booking,
                'notifiable' => $notifiable,
            ]);
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => 'Your booking for Room ' . $this->booking->room_number . ' has been declined.',
            'room_number' => $this->booking->room_number,
            'room_type' => $this->booking->room_type,
            'check_in_date' => $this->booking->check_in_date,
            'check_out_date' => $this->booking->check_out_date,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
