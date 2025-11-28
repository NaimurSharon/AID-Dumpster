<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Booking;

class NewBookingNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking->load(['service', 'user']); // Eager load relationships
    }

    public function build()
    {
        return $this->subject('New Booking Received')
                   ->view('emails.new_booking_notification');
    }
}