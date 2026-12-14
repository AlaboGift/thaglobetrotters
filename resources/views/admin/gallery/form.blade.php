@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y" style="max-width:980px">
  <a href="{{ url('admin/gallery') }}"><i class="bx bx-chevron-left"></i> All past trips</a>
  <h4 class="mt-3">{{ $title }}</h4>
  <x-notification />
  @if ($errors->any())<p class="text-muted">If you chose photos, please choose them again.</p>@endif

  <form id="albumForm" method="POST" enctype="multipart/form-data" action="{{ url($trip->exists ? 'admin/gallery/edit/'.$trip->id : 'admin/gallery/store') }}">
    @csrf
    <div class="card mb-4"><div class="card-body">
      <h5>About the trip</h5>
      <label class="form-label" for="title">Name *</label>
      <input class="form-control mb-3" id="title" name="title" maxlength="255" value="{{ old('title', $trip->title) }}" placeholder="For example: Zanzibar Girls Trip" required @unless($trip->exists) autofocus @endunless>
      <div class="row g-3 mb-3">
        <div class="col-md-6"><label class="form-label" for="place">Place (optional)</label><input class="form-control" id="place" name="place" maxlength="255" value="{{ old('place', $trip->place) }}" placeholder="For example: Zanzibar, Tanzania"></div>
        <div class="col-md-6"><label class="form-label" for="trip_date">When was it? (optional)</label><input class="form-control" type="date" id="trip_date" name="trip_date" max="{{ today()->toDateString() }}" value="{{ old('trip_date', $trip->trip_date?->toDateString()) }}"></div>
      </div>
      <label class="form-label" for="description">A few words about it (optional)</label>
      <textarea class="form-control mb-3" id="description" name="description" rows="3" maxlength="5000">{{ old('description', $trip->description) }}</textarea>
      <label class="d-block"><input class="form-check-input me-2" type="checkbox" name="is_published" value="1" @checked(old('_token') ? old('is_published') : $trip->is_published)>Show on the website</label>
    </div></div>

    <div class="card mb-4"><div class="card-body">
      <h5>{{ $trip->exists ? 'Add more photos' : 'Photos' }}</h5>
      <p class="text-muted">Choose up to {{ $maxPhotos }} photos at a time, {{ $maxMb }} MB each. Large photos are made smaller, and their hidden details, like location, are removed.</p>
      <input class="form-control" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
      <div class="photos mt-3" id="previews"></div>
    </div></div>

    <div class="d-flex gap-2 mb-4"><button class="btn btn-primary" id="save">{{ $trip->exists ? 'Save changes' : 'Save past trip' }}</button><a class="btn btn-outline-secondary" href="{{ url('admin/gallery') }}">Cancel</a></div>
  </form>

  @if ($trip->exists)
    <div class="card"><div class="card-body">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><h5 class="m-0">Photos ({{ $trip->photos->count() }})</h5>@if ($trip->is_published && $trip->photos->count())<a href="{{ url('gallery/'.$trip->slug) }}" target="_blank" rel="noopener">View on website</a>@endif</div>
      @if ($trip->photos->count())
        @php $coverId = $trip->coverPhoto()?->id; @endphp
        <div class="row g-3">
          @foreach ($trip->photos as $photo)
            <div class="col-6 col-md-4 col-lg-3"><div class="shot-admin">
              <a href="{{ $photo->url() }}" target="_blank" rel="noopener"><img src="{{ $photo->thumbUrl() }}" alt="Photo {{ $loop->iteration }}" loading="lazy"></a>
              <div class="d-flex justify-content-between align-items-center p-2">
                @if ($photo->id === $coverId)<span class="pill pill-active">Cover</span>@else<a class="small confirm" data-text="Use this photo as the cover?" href="{{ url('admin/gallery/photos/'.$photo->id.'/cover') }}">Make cover</a>@endif
                <a class="text-danger confirm" aria-label="Delete photo {{ $loop->iteration }}" data-text="Delete this photo?" href="{{ url('admin/gallery/photos/'.$photo->id.'/delete') }}"><i class="bx bx-trash"></i></a>
              </div>
            </div></div>
          @endforeach
        </div>
      @else
        <p class="text-muted m-0">No photos yet. Choose some above and save. The trip shows on the website once it has photos.</p>
      @endif
    </div></div>
  @endif
</div>
@endsection
@push('page-script')
<script>
(function () {
  const input = document.getElementById('photos'), max = {{ $maxPhotos }}, each = {{ $maxMb }} * 1048576;
  const limit = {{ ini_parse_quantity(ini_get('post_max_size')) ?: 0 }};
  input.addEventListener('change', () => {
    const files = [...input.files], total = files.reduce((s, f) => s + f.size, 0);
    let bad = '';
    if (files.length > max) bad = 'Choose up to ' + max + ' photos at a time.';
    else if (files.some((f) => f.size > each)) bad = 'Each photo must be {{ $maxMb }} MB or smaller.';
    else if (limit && total > limit * 0.95) bad = 'These photos are too big together. Choose fewer, then add the rest after saving.';
    if (bad) { toastr.error(bad); input.value = ''; }
    document.getElementById('previews').replaceChildren(...(bad ? [] : files).map((f) => { const i = document.createElement('img'); i.src = URL.createObjectURL(f); i.alt = f.name; return i; }));
  });
  document.getElementById('albumForm').addEventListener('submit', () => {
    const b = document.getElementById('save'); b.disabled = true;
    b.textContent = input.files.length ? 'Uploading ' + input.files.length + ' photo(s)...' : 'Saving...';
  });
})();
</script>
@endpush
