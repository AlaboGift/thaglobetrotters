@extends('layouts.admin')
@section('content')
@php $pills = [\App\Models\General\Review::PENDING => 'pill-pending', \App\Models\General\Review::APPROVED => 'pill-active', \App\Models\General\Review::HIDDEN => '']; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h4 class="mb-1">{{ $title }}</h4><span class="text-muted">Visitors write reviews on trip pages. Only approved reviews show on the website.</span></div>
    <div class="d-flex gap-2">
      <form method="GET"><input type="hidden" name="status" value="{{ $status }}"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search reviews" aria-label="Search reviews"></form>
      <a class="btn btn-primary text-nowrap" href="{{ url('admin/reviews/create') }}"><i class="bx bx-plus me-1"></i>Add a review</a>
    </div>
  </div>
  <div class="tabs">
    <a href="{{ url('admin/reviews') }}" class="{{ $status ? '' : 'on' }}">All ({{ $counts->sum() }})</a>
    @foreach (\App\Models\General\Review::STATUSES as $key => $label)
      <a href="{{ url('admin/reviews?status='.$key) }}" class="{{ $status === $key ? 'on' : '' }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
    @endforeach
  </div>
  <div class="card">
    @if ($reviews->count())
      <div class="table-responsive"><table class="table">
        <thead><tr><th>Reviewer</th><th>Trip</th><th>Rating</th><th>Review</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($reviews as $item)
          <tr>
            <td><a class="fw-semibold" href="{{ url('admin/reviews/edit/'.$item->id) }}">{{ $item->name }}</a>
              @if ($item->verified)<i class="bx bxs-badge-check text-success" title="Travelled with us"></i>@endif
              <br><small class="text-muted">{{ $item->email ?: 'No email' }}</small></td>
            <td style="min-width:150px">{{ $item->package?->name ?? 'General' }}</td>
            <td class="text-nowrap"><span class="stars-admin" title="{{ $item->rating }} of 5">{{ str_repeat('★', $item->rating) }}<span>{{ str_repeat('★', 5 - $item->rating) }}</span></span></td>
            <td style="min-width:220px">{{ Str::limit($item->review, 80) }}</td>
            <td class="text-nowrap"><span class="pill {{ $pills[$item->status] ?? '' }}">{{ $item->statusText() }}</span><br><small class="text-muted">{{ $item->created_at->diffForHumans() }}</small></td>
            <td class="text-nowrap">
              @if ($item->status !== \App\Models\General\Review::APPROVED)
                <form method="POST" action="{{ url('admin/reviews/status/'.$item->id) }}" class="d-inline">@csrf<input type="hidden" name="status" value="ACTIVE"><button class="btn btn-sm btn-primary">Approve</button></form>
              @else
                <form method="POST" action="{{ url('admin/reviews/status/'.$item->id) }}" class="d-inline">@csrf<input type="hidden" name="status" value="INACTIVE"><button class="btn btn-sm btn-outline-secondary">Hide</button></form>
              @endif
              <a class="btn btn-sm btn-outline-primary" href="{{ url('admin/reviews/edit/'.$item->id) }}">Edit</a>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table></div>
      @if ($reviews->hasPages())<div class="p-3">{{ $reviews->links() }}</div>@endif
    @else
      <div class="empty"><i class="bx bx-star"></i>{{ request('search') || $status ? 'No reviews match.' : 'No reviews yet. They will appear here when visitors write them on trip pages.' }}</div>
    @endif
  </div>
</div>
@endsection
