@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <a href="{{ url('admin/reviews') }}"><i class="bx bx-chevron-left"></i> All reviews</a>
  <h4 class="my-3">{{ $title }}</h4>
  <div class="row g-4">
    <div class="col-lg-8"><div class="card"><div class="card-body">
      <x-notification />
      @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      <form method="POST" action="{{ $item->exists ? url('admin/reviews/edit/'.$item->id) : url('admin/reviews/store') }}" id="reviewForm">
        @csrf
        <label class="form-label" for="package_id">Trip</label>
        <select class="form-select mb-3" id="package_id" name="package_id">
          <option value="">General review (not about one trip)</option>
          @foreach ($packages as $package)<option value="{{ $package->id }}" @selected((int) old('package_id', $item->package_id) === $package->id)>{{ $package->name }}{{ $package->status === 'ACTIVE' ? '' : ' (not live)' }}</option>@endforeach
        </select>
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="80" required></div>
          <div class="col-md-6"><label class="form-label" for="location">City or country <span class="text-muted">(optional)</span></label><input class="form-control" id="location" name="location" value="{{ old('location', $item->location) }}" maxlength="80"></div>
          <div class="col-12"><label class="form-label" for="email">Email <span class="text-muted">(optional, never shown)</span></label><input class="form-control" type="email" id="email" name="email" value="{{ old('email', $item->email) }}"></div>
        </div>
        <label class="form-label d-block">Rating</label>
        <div class="btn-group mb-3" role="group" aria-label="Rating">
          @for ($star = 1; $star <= 5; $star++)
            <input type="radio" class="btn-check" name="rating" id="rate{{ $star }}" value="{{ $star }}" @checked((int) old('rating', $item->rating) === $star) required>
            <label class="btn btn-outline-warning" for="rate{{ $star }}">{{ $star }} ★</label>
          @endfor
        </div>
        <label class="form-label d-block" for="review">Review</label>
        <textarea class="form-control mb-3" id="review" name="review" rows="7" maxlength="2000" required>{{ old('review', $item->review) }}</textarea>
        <div class="form-check mb-1">
          <input type="hidden" name="verified" value="0">
          <input class="form-check-input" type="checkbox" id="verified" name="verified" value="1" @checked(old('verified', $item->verified))>
          <label class="form-check-label" for="verified">Show a "Travelled with us" badge</label>
        </div>
        <small class="text-muted d-block mb-3">Ticked for you when the email matches a paid booking for this trip.</small>
      </form>
    </div></div></div>
    <div class="col-lg-4"><div class="card"><div class="card-body">
      <label class="form-label" for="status">Status</label>
      <select class="form-select mb-2" id="status" name="status" form="reviewForm">
        @foreach (\App\Models\General\Review::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $item->status) === $key)>{{ $label }}</option>@endforeach
      </select>
      <small class="text-muted d-block mb-3">Only approved reviews show on the website.</small>
      <button class="btn btn-primary w-100" form="reviewForm">{{ $item->exists ? 'Save' : 'Add review' }}</button>
      @if ($item->exists)
        <dl class="facts mt-4 mb-0">
          <div><dt>Received</dt><dd>{{ $item->created_at->format('j M Y, g:i A') }}</dd></div>
          @if ($item->package && $item->package->status === 'ACTIVE')<div><dt>On the website</dt><dd><a href="{{ $item->package->url() }}#reviews" target="_blank" rel="noopener">Open trip page</a></dd></div>@endif
        </dl>
        <a class="confirm text-danger d-block text-center mt-3" data-text="This review will be deleted for good." href="{{ url('admin/reviews/delete/'.$item->id) }}">Delete review</a>
      @endif
    </div></div></div>
  </div>
</div>
@endsection
