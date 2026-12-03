<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminAlert extends Mailable
{
    public function __construct(
        public string $heading,
        public string $senderName,
        public string $senderEmail,
        public array $details,
        public ?string $body,
        public string $link,
    ) {}

    public function envelope(): Envelope
    {
        // Replying to the alert goes straight to the visitor.
        return new Envelope(
            subject: "{$this->heading} from {$this->senderName}",
            replyTo: [new Address($this->senderEmail, $this->senderName)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin-alert');
    }

    /**
     * Send once the visitor already has their page, so no queue worker is needed
     * and a mail problem never loses or blocks their submission.
     */
    public function sendLater(): void
    {
        dispatch(function () {
            try {
                Mail::to(config('mail.admin_address'))->send($this);
            } catch (\Throwable $e) {
                Log::error('Admin alert email failed: '.$e->getMessage());
            }
        })->afterResponse();
    }
}
