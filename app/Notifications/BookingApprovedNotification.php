<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingApprovedNotification extends Notification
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
        $nights = \Illuminate\Support\Carbon::parse($this->booking->check_in_date)
            ->diffInDays(\Illuminate\Support\Carbon::parse($this->booking->check_out_date));

        return (new MailMessage)
            ->subject('Booking Approved — Room ' . $this->booking->room_number)
            ->view('emails.booking-approved', [
                'booking' => $this->booking,
                'notifiable' => $notifiable,
                'nights' => $nights,
            ]);
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => 'Your booking for Room ' . $this->booking->room_number . ' has been approved.',
            'room_number' => $this->booking->room_number,
            'room_type' => $this->booking->room_type,
            'check_in_date' => $this->booking->check_in_date,
            'check_out_date' => $this->booking->check_out_date,
            'total_price' => $this->booking->total_price,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
