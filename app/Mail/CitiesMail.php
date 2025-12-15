<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CitiesMail extends Mailable
{
    use Queueable;

    
    private $cities;
    private $countyId;
    private $letter;
    
    /**
     * Create a new message instance.
     */
    public function __construct($cities, $countyId = null, $letter = null)
    {
        $this->cities = $cities;
        $this->countyId = $countyId;
        $this->letter = $letter;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Cities Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.cities',
            with: [
                'entities' => $this->cities,
                'countyId' => $this->countyId,
                'letter' => $this->letter
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
