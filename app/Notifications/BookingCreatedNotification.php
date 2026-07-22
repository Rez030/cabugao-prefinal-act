<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingCreatedNotification extends Notification
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Define the delivery pipelines.
     */
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Build the structural email layout.
     */
    public function toMail($notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $nights = \Illuminate\Support\Carbon::parse($this->booking->check_in_date)
            ->diffInDays(\Illuminate\Support\Carbon::parse($this->booking->check_out_date));

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Booking Confirmed — Room ' . $this->booking->room_number)
            ->view('emails.booking-confirmed', [
                'booking' => $this->booking,
                'notifiable' => $notifiable,
                'nights' => $nights,
            ]);
    }

    /**
     * Keep this here so it still logs inside the database notifications table.
     */
    public function toArray($notifiable): array
    {
        return [
            'message'    => 'New booking confirmed for Room ' . $this->booking->room_number,
            'room_type'  => $this->booking->room_type,
            'room_number'=> $this->booking->room_number,
            'check_in_date'   => $this->booking->check_in_date,
            'check_out_date'  => $this->booking->check_out_date,
            'total_price'=> $this->booking->total_price,
            'timestamp'  => now()->toIso8601String(),
        ];
    }
}
