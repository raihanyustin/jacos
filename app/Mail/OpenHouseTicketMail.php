<?php

namespace App\Mail;

use App\Models\OpenHouseBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OpenHouseTicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public OpenHouseBooking $booking;

    public function __construct(OpenHouseBooking $booking)
    {
        $this->booking = $booking;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi E-Ticket Open House JACOS — ' . $this->booking->booking_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.open-house-ticket',
        );
    }
}