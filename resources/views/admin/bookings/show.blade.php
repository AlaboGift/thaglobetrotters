@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <a href="{{ url('admin/bookings') }}"><i class="bx bx-chevron-left"></i> All bookings</a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-3">
    <h4 class="mb-0">{{ $item->name }} <span class="pill pill-{{ strtolower($item->status) }}">{{ strtolower($item->status) }}</span></h4>
    <a class="btn btn-primary" href="mailto:{{ $item->email }}"><i class="bx bx-envelope me-1"></i>Email</a>
  </div>
  @if ($item->status === 'REVIEW')<div class="alert alert-warning">The amount paid does not match the booking total. Check this payment in Paystack.</div>@endif
  <div class="row g-4">
    <div class="col-lg-8"><div class="card"><div class="card-body"><dl class="facts">
      @foreach (['Package' => $item->package_name, 'Trip dates' => $item->start_date->format('j M Y').' - '.$item->end_date->format('j M Y'), 'Travelers' => $item->travelers, 'Price each' => money($item->unit_price, $item->currency), 'Total' => money($item->amount, $item->currency), 'Email' => $item->email, 'Phone' => $item->phone, 'Reference' => $item->reference, 'Booked' => $item->created_at->format('j M Y, g:i A'), 'Paid' => $item->paid_at?->format('j M Y, g:i A') ?? 'Not yet'] as $label => $value)
        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
      @endforeach
    </dl></div></div></div>
    <div class="col-lg-4"><div class="card"><div class="card-body"><x-notification />
      @if (in_array($item->status, ['PENDING', 'FAILED']))
        <form method="POST" action="{{ url('admin/bookings/'.$item->id.'/check') }}" class="mb-4">@csrf<button class="btn btn-outline-primary w-100">Check payment with Paystack</button></form>
      @endif
      <form method="POST" action="{{ url('admin/bookings/'.$item->id) }}">@csrf
        <label class="form-label" for="admin_notes">Private notes</label>
        <textarea class="form-control mb-3" rows="6" name="admin_notes" id="admin_notes">{{ old('admin_notes', $item->admin_notes) }}</textarea>
        <button class="btn btn-primary w-100">Save notes</button>
      </form>
    </div></div></div>
  </div>
</div>
@endsection
