<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ETicketMail extends Mailable
{
  use Queueable, SerializesModels;

  public function __construct(public Ticket $ticket)
  {
    $this->ticket->loadMissing([
      'reservation.user',
      'reservation.campingArea',
      'reservation.areas.campingArea',
      'reservation.items.facility',
    ]);
  }

  public function envelope(): Envelope
  {
    return new Envelope(
      subject: 'Your Bukit Embun E-Ticket — ' . $this->ticket->reservation->booking_code,
    );
  }

  public function content(): Content
  {
    return new Content(
      view: 'emails.e-ticket',
      with: [
        'ticket' => $this->ticket,
        'reservation' => $this->ticket->reservation,
        'ticketUrl' => route('tickets.show', $this->ticket),
      ],
    );
  }
}
