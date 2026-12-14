@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h4 class="mb-1">{{ $title }}</h4><span class="text-muted">Group photos from trips you have run. They show on the website under Past Trips.</span></div>
    <div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ url('gallery') }}" target="_blank" rel="noopener">View on website</a><a class="btn btn-primary text-nowrap" href="{{ url('admin/gallery/create') }}"><i class="bx bx-plus me-1"></i>Add a past trip</a></div>
  </div>
  @if ($trips->count())
    <div class="row g-4">
      @foreach ($trips as $trip)
        <div class="col-sm-6 col-xl-4"><div class="card h-100 pkg">
          <a href="{{ url('admin/gallery/edit/'.$trip->id) }}">@if ($cover = $trip->coverPhoto())<img src="{{ $cover->thumbUrl() }}" alt="">@else<div class="empty m-0" style="height:180px"><i class="bx bx-image-add"></i>No photos yet</div>@endif</a>
          <div class="card-body">
            <h5 class="mb-1"><a class="text-body" href="{{ url('admin/gallery/edit/'.$trip->id) }}">{{ $trip->title }}</a></h5>
            <p class="text-muted small mb-2">{{ collect([$trip->place, $trip->dateText()])->filter()->join(' · ') ?: 'No place or date' }}</p>
            <span class="pill {{ $trip->is_published && $trip->photos_count ? 'pill-active' : '' }}">{{ ! $trip->is_published ? 'hidden' : ($trip->photos_count ? 'on website' : 'needs photos') }}</span>
            <span class="text-muted small ms-1">{{ $trip->photos_count }} {{ Str::plural('photo', $trip->photos_count) }}</span>
            <div class="d-flex gap-2 mt-3"><a class="btn btn-sm btn-primary" href="{{ url('admin/gallery/edit/'.$trip->id) }}">Edit and add photos</a>
              <a class="btn btn-sm btn-outline-danger confirm" data-text="Delete {{ $trip->title }} and all its photos?" href="{{ url('admin/gallery/delete/'.$trip->id) }}">Delete</a></div>
          </div>
        </div></div>
      @endforeach
    </div>
    <div class="mt-4">{{ $trips->links() }}</div>
  @else
    <div class="card"><div class="empty"><i class="bx bx-images"></i><p>No past trips yet. Add one with its group photos.</p><a class="btn btn-primary" href="{{ url('admin/gallery/create') }}">Add a past trip</a></div></div>
  @endif
</div>
@endsection
