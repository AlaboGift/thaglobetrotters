@extends('layouts.landing')
@section('content')
<section class="padding-medium"><div class="container text-center" style="max-width:640px">
  @if ($booking->status === 'PAID')
    <h2>Payment received. Thank you!</h2><p>Your booking is confirmed.</p>
  @elseif ($booking->status === 'REVIEW')
    <h2>We are checking your payment</h2><p>We received a payment and our team will contact you. Please do not pay again.</p>
  @elseif ($booking->status === 'FAILED')
    <h2>Payment did not go through</h2><p>You can go back to the package and try again.</p>
  @else
    <h2>Payment not confirmed yet</h2><p>If you paid, wait a moment and reload this page. Please do not pay again.</p>
  @endif
  <div class="bg-light rounded-4 p-4 my-4 text-start">
    <p><strong>Package:</strong> {{ $booking->package_name }}</p>
    <p><strong>Dates:</strong> {{ $booking->start_date->format('j M Y') }} - {{ $booking->end_date->format('j M Y') }}</p>
    <p><strong>Travelers:</strong> {{ $booking->travelers }}</p>
    <p><strong>Total:</strong> {{ money($booking->amount, $booking->currency) }}</p>
    <p class="mb-0 text-break"><strong>Reference:</strong> {{ $booking->reference }}</p>
  </div>
  <a class="btn btn-primary text-white" href="{{ url('packages') }}">See all packages</a>
</div></section>
@endsection
