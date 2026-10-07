<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class ContactInquiry extends Mailable
{
    use Queueable, SerializesModels;

    public array $inquiry;

    /**
     * Create a new message instance.
     */
    public function __construct(array $inquiry)
    {
        $this->inquiry = $inquiry;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = 'New Customer Inquiry: ' . ($this->inquiry['name'] ?? 'Website Visitor');
        if (!empty($this->inquiry['order_number'])) {
            $subject .= ' (Ref: ' . $this->inquiry['order_number'] . ')';
        }

        return new Envelope(
            subject: $subject,
            replyTo: [
                new Address($this->inquiry['email'], $this->inquiry['name']),
            ],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact.inquiry',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
