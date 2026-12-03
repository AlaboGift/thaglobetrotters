<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Services\PaystackCheckout;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function __construct(private PaystackCheckout $paystack) {}

    public function store(Request $request, $slug)
    {
        $package = Package::published()->where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'travelers' => 'required|integer|min:1|max:5',
        ]);

        if (! $package->bookable()) {
            return back()->withInput()->withErrors(['package' => 'This package cannot be booked right now.']);
        }

        // The price always comes from the database, never from the browser.
        $booking = Booking::create($data + [
            'reference' => 'TGT-'.Str::random(24),
            'package_id' => $package->id,
            'package_name' => $package->name,
            'start_date' => $package->start_date,
            'end_date' => $package->end_date,
            'unit_price' => $package->price,
            'amount' => round($package->price * $data['travelers'], 2),
            'currency' => config('services.paystack.currency'),
            'status' => Booking::PENDING,
        ]);

        try {
            return redirect()->away($this->paystack->start($booking));
        } catch (\Throwable $e) {
            Log::error("Paystack could not start {$booking->reference}: ".$e->getMessage());
            $booking->update(['status' => Booking::FAILED]);

            return back()->withInput()->withErrors(['package' => 'We could not start the payment. You have not been charged. Please try again.']);
        }
    }

    // Paystack sends the customer back here.
    public function callback(Request $request)
    {
        $reference = (string) $request->query('reference');

        try {
            $booking = $this->paystack->confirm($reference);
        } catch (\Throwable $e) {
            Log::error("Paystack check failed for a booking: ".$e->getMessage());
            $booking = Booking::where('reference', $reference)->first();
        }

        abort_unless($booking, 404);

        return view('landing.booking', ['title' => 'Your booking', 'booking' => $booking]);
    }

    // Paystack calls this itself, even if the customer closes the page.
    public function webhook(Request $request)
    {
        $secret = (string) config('services.paystack.secret');
        $expected = hash_hmac('sha512', $request->getContent(), $secret);
        abort_unless($secret !== '' && hash_equals($expected, (string) $request->header('x-paystack-signature')), 401);

        if ($request->json('event') === 'charge.success') {
            // An error here returns a 500, so Paystack tries again later.
            $this->paystack->confirm((string) $request->json('data.reference'));
        }

        return response('OK');
    }

    public function index(Request $request)
    {
        $title = 'Bookings';
        $counts = Booking::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $bookings = Booking::query()
            ->when($request->search, fn ($query, $search) => $query->where(
                fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%")
                    ->orWhere('reference', 'like', "%$search%")->orWhere('package_name', 'like', "%$search%")
            ))
            ->statusFilter()
            ->latest()->latest('id')->paginate(20)->withQueryString();

        return view('admin.bookings.index', compact('title', 'bookings', 'counts'));
    }

    public function show($id)
    {
        $item = Booking::findOrFail($id);
        $title = "Booking by {$item->name}";

        return view('admin.bookings.show', compact('title', 'item'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['admin_notes' => 'nullable|string|max:5000']);
        Booking::findOrFail($id)->update($data);
        Toastr::success('Notes saved');

        return back();
    }

    public function check($id)
    {
        try {
            $booking = $this->paystack->confirm(Booking::findOrFail($id)->reference);
            Toastr::success('Payment status: '.strtolower($booking->status));
        } catch (\Throwable $e) {
            Log::error('Paystack check failed: '.$e->getMessage());
            Toastr::error('Could not check with Paystack. Nothing was changed.');
        }

        return back();
    }
}
