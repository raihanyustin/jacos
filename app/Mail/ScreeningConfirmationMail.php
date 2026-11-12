<?php

namespace App\Mail;

use App\Models\StudentScreening;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScreeningConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public StudentScreening $screening;

    public function __construct(StudentScreening $screening)
    {
        $this->screening = $screening;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bukti Konfirmasi Observasi Kesiapan Belajar JACOS — ' . $this->screening->confirmation_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.screening-confirmation',
        );
    }
}