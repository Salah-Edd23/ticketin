<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;
    public $pdfPath; // ✅ Ajout de cette ligne

    public function __construct(Reservation $reservation, $pdfPath)
    {
        $this->reservation = $reservation;
        $this->pdfPath = $pdfPath;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎫 Votre ticket pour l\'événement',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.ticket',
            with: [
                'reservation' => $this->reservation
            ]
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfPath)
                ->as('ticket.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
