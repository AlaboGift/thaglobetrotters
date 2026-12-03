<?php

namespace App\Services;

use App\Mail\AdminAlert;
use App\Mail\CustomerMail;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackCheckout
{
    private function http()
    {
        return Http::baseUrl('https://api.paystack.co')
            ->withToken(config('services.paystack.secret'))
            ->acceptJson()->timeout(20);
    }

    public static function ready(): bool
    {
        return filled(config('services.paystack.secret'));
    }

    /** Returns the Paystack page where the customer pays. */
    public function start(Booking $booking): string
    {
        return $this->http()->post('/transaction/initialize', [
            'reference' => $booking->reference,
            'email' => $booking->email,
            'amount' => $booking->amountInSubunits(),
            'currency' => $booking->currency,
            'callback_url' => url('booking/callback'),
            'metadata' => ['booking_id' => $booking->id, 'package' => $booking->package_name],
        ])->throw()->json('data.authorization_url') ?? throw new \RuntimeException('Paystack gave no payment link');
    }

    /** Asks Paystack what really happened, then updates the booking. Safe to call twice. */
    public function confirm(string $reference): ?Booking
    {
        if (! Booking::where('reference', $reference)->exists()) {
            return null;
        }

        $data = $this->http()->get('/transaction/verify/'.rawurlencode($reference))->throw()->json('data');

        [$booking, $changed] = DB::transaction(function () use ($reference, $data) {
            $booking = Booking::where('reference', $reference)->lockForUpdate()->first();

            if (in_array($booking->status, [Booking::PAID, Booking::REVIEW])) {
                return [$booking, false];
            }

            if (($data['status'] ?? null) === 'success' && ($data['reference'] ?? null) === $reference) {
                $correct = (int) $data['amount'] === $booking->amountInSubunits() && $data['currency'] === $booking->currency;
                $booking->update(['status' => $correct ? Booking::PAID : Booking::REVIEW, 'paid_at' => now()]);

                if (! $correct) {
                    Log::warning("Booking {$reference}: amount paid does not match.");
                }

                return [$booking, true];
            }

            if (in_array($data['status'] ?? null, ['failed', 'reversed'])) {
                $booking->update(['status' => Booking::FAILED]);
            }

            return [$booking, false];
        });

        if ($changed) {
            $heading = $booking->status === Booking::PAID ? 'New paid booking' : 'Booking needs checking';
            (new AdminAlert($heading, $booking->name, $booking->email, [
                'Package' => $booking->package_name,
                'Name' => $booking->name,
                'Email' => $booking->email,
                'Phone' => $booking->phone,
                'Travelers' => $booking->travelers,
                'Booking total' => money($booking->amount, $booking->currency),
                'Reference' => $booking->reference,
            ], null, url("admin/bookings/{$booking->id}")))->sendLater();
            CustomerMail::booking($booking)->sendLater($booking->email);
        }

        return $booking;
    }
}
