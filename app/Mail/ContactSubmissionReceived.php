<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactSubmissionReceived extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public ContactSubmission $submission
    ) {

    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $name = trim(
            $this->submission->first_name . ' ' .
            $this->submission->last_name
        );

        return new Envelope(
            replyTo: [
                new Address(
                    $this->submission->email,
                    $name
                ),
            ],
            subject: 'New Contact Submission: ' . $this->getSubject()
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-submission-received',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    private function getSubject(): string
    {
        if (
            $this->submission->subject === 'other' &&
            $this->submission->custom_subject
        ) {
            return $this->submission->custom_subject;
        }

        return $this->submission->subject;
    }


}
