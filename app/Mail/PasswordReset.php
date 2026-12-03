<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PasswordReset extends Mailable
{
    public string $link;

    public function __construct(public string $name, string $email, string $token)
    {
        // Always the site's own address (APP_URL). Building it from the request
        // would let someone send a person a link to a fake site.
        $this->link = rtrim(config('app.url'), '/').'/reset-password/'.$token.'?email='.urlencode($email);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reset your password');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.password-reset');
    }
}
