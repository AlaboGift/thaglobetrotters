@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h4 class="mb-0">{{ $title }}</h4>
    <form method="GET"><input type="hidden" name="status" value="{{ request('status') }}"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search name, email, WhatsApp" aria-label="Search"></form>
  </div>
  <div class="tabs">
    <a href="{{ url('admin/custom-requests') }}" class="{{ request('status') ? '' : 'on' }}">All ({{ $counts->sum() }})</a>
    @foreach (\App\Enums\CustomRequestStatus::getValues() as $status)
      <a href="{{ url('admin/custom-requests?status='.$status) }}" class="{{ request('status') === $status ? 'on' : '' }}">{{ strtolower($status) }} ({{ $counts[$status] ?? 0 }})</a>
    @endforeach
  </div>
  <div class="card">
    @if ($requests->count())
      @include('admin.custom-requests._rows')
      @if ($requests->hasPages())<div class="p-3">{{ $requests->links() }}</div>@endif
    @else
      <div class="empty"><i class="bx bx-envelope"></i>No custom requests here yet.</div>
    @endif
  </div>
</div>
@endsection
