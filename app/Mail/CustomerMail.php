<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class CustomerMail extends Mailable
{
    public function __construct(
        public string $heading,
        public string $body,
        public array $details = [],
        public string $greeting = 'Hello,',
    ) {}

    /**
     * The two public forms can be filled in with anyone's address, so these
     * emails never repeat what was typed: they could be used to send spam.
     */
    public static function messageReceived(string $subject): self
    {
        return new self('We received your message', 'Thank you for contacting us. We will reply as soon as we can.', ['Subject' => $subject]);
    }

    public static function requestReceived(int $travelers): self
    {
        return new self('We received your trip request', 'Thank you for your request. Our team will contact you to plan your trip. You have not been charged.', ['Travelers' => $travelers]);
    }

    public static function booking(Booking $booking): self
    {
        $paid = $booking->status === Booking::PAID;

        return new self(
            $paid ? 'Your booking is confirmed' : 'We are checking your payment',
            $paid
                ? 'Thank you. We received your payment and your booking is confirmed. Please keep this email.'
                : 'We received a payment, but we need to check it before we confirm your booking. Our team will contact you. Please do not pay again.',
            [
                'Package' => $booking->package_name,
                'Dates' => $booking->start_date->format('j M Y').' - '.$booking->end_date->format('j M Y'),
                'Travelers' => $booking->travelers,
                $paid ? 'Total paid' : 'Booking total' => money($booking->amount, $booking->currency),
                'Reference' => $booking->reference,
            ],
            "Hello {$booking->name},",
        );
    }

    public function envelope(): Envelope
    {
        // Replies go to the team.
        return new Envelope(subject: $this->heading, replyTo: [new Address(config('mail.admin_address'))]);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.customer');
    }

    /** Public forms: at most 3 emails an hour to one address. */
    public function sendLimited(string $email): void
    {
        if (RateLimiter::attempt('customer-mail:'.sha1(strtolower($email)), 3, fn () => true, 3600)) {
            $this->sendLater($email);
        }
    }

    /** Sent after the page is shown, so a mail problem never blocks the visitor. */
    public function sendLater(string $email): void
    {
        dispatch(function () use ($email) {
            try {
                Mail::to($email)->send($this);
            } catch (\Throwable $e) {
                Log::error('Customer email failed: '.$e->getMessage());
            }
        })->afterResponse();
    }
}
