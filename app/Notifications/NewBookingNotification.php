<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewBookingNotification extends Notification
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
            ->subject('New Booking Pending Approval — Room ' . $this->booking->room_number)
            ->view('emails.new-booking-admin', [
                'booking' => $this->booking,
                'notifiable' => $notifiable,
            ]);
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => 'New booking pending approval for Room ' . $this->booking->room_number . ' by ' . $this->booking->guest_name . '.',
            'room_number' => $this->booking->room_number,
            'room_type' => $this->booking->room_type,
            'guest_name' => $this->booking->guest_name,
            'check_in_date' => $this->booking->check_in_date,
            'check_out_date' => $this->booking->check_out_date,
            'total_price' => $this->booking->total_price,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
