@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h4 class="mb-1">Welcome, {{ auth()->user()->name }}</h4><span class="text-muted">Here is what is happening with your trips.</span></div>
    <a class="btn btn-primary" href="{{ url('admin/packages/create') }}"><i class="bx bx-plus me-1"></i>Create package</a>
  </div>
  @if ($pendingReviews)
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2"><span><i class="bx bx-star me-1"></i>{{ $pendingReviews }} {{ Str::plural('review', $pendingReviews) }} waiting for you to check.</span><a class="btn btn-sm btn-warning" href="{{ url('admin/reviews?status=PENDING') }}">Check reviews</a></div>
  @endif
  <div class="row g-4 mb-4">
    @foreach ($stats as [$label, $number, $icon, $path])
      <div class="col-sm-6 col-xl-4"><a class="card stat flex-row" href="{{ url($path) }}"><i class="bx {{ $icon }}"></i><span><strong>{{ $number }}</strong><span class="text-muted">{{ $label }}</span></span></a></div>
    @endforeach
  </div>
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">Latest bookings</h5><a href="{{ url('admin/bookings') }}">View all</a></div>
    @if ($bookings->count()) @include('admin.bookings._rows')
    @else <div class="empty"><i class="bx bx-calendar-check"></i>No bookings yet. New ones will show up here.</div> @endif
  </div>
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">Latest custom requests</h5><a href="{{ url('admin/custom-requests') }}">View all</a></div>
    @if ($requests->count()) @include('admin.custom-requests._rows')
    @else <div class="empty"><i class="bx bx-envelope"></i>No custom requests yet. New ones will show up here.</div> @endif
  </div>
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">Latest messages</h5><a href="{{ url('admin/messages') }}">View all</a></div>
    @if ($messages->count()) @include('admin.messages._rows')
    @else <div class="empty"><i class="bx bx-message-detail"></i>No messages yet. New ones will show up here.</div> @endif
  </div>
  <div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">Newest packages</h5><a href="{{ url('admin/packages') }}">View all</a></div>
    <div class="table-responsive"><table class="table"><tbody>
      @foreach ($packages as $package)
        <tr><td style="width:80px"><img class="thumb" src="{{ $package->getImageUrl() }}" alt=""></td><td><a class="fw-semibold" href="{{ url('admin/packages/edit/'.$package->id) }}">{{ $package->name }}</a><br><small class="text-muted">{{ $package->category->name ?? 'Others' }}</small></td><td>{{ money($package->price) }}</td><td><span class="pill pill-{{ strtolower($package->status) }}">{{ strtolower($package->status) }}</span></td></tr>
      @endforeach
    </tbody></table></div>
  </div>
</div>
@endsection
