@extends('layouts.admin')
@section('content')
@php $isSub = (bool) $category->parent_id; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
  <a href="{{ url('admin/categories') }}"><i class="bx bx-chevron-left"></i> All categories</a>
  <div class="card mt-3" style="max-width:720px"><div class="card-body">
    <h4>{{ $title }}</h4><x-notification />
    <form method="POST" enctype="multipart/form-data" action="{{ url($category->exists ? 'admin/categories/edit/'.$category->id : 'admin/categories/store') }}">
      @csrf <input type="hidden" name="settings" value="1">
      <label class="form-label" for="name">Name *</label>
      <input class="form-control mb-3" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="{{ $isSub ? 'For example: Kenya Trips' : 'For example: Africa' }}" maxlength="255" required autofocus>
      @if ($isSub)
        <label class="form-label" for="parent_id">Inside which category? *</label>
        <select class="form-select mb-3" id="parent_id" name="parent_id" required>
          @foreach ($parents as $parent)<option value="{{ $parent->id }}" @selected((int) old('parent_id', $category->parent_id) === $parent->id)>{{ $parent->name }} ({{ ucfirst(strtolower($parent->category_type)) }})</option>@endforeach
        </select>
      @else
        <span class="form-label d-block">Trip type *</span>
        <div class="choices mb-3">
          @foreach (['NIGERIAN' => 'Trips inside Nigeria', 'INTERNATIONAL' => 'Trips to other countries'] as $type => $help)
            <label class="choice"><input type="radio" name="category_type" value="{{ $type }}" @checked(old('category_type', $category->category_type) === $type) required><span><strong>{{ ucfirst(strtolower($type)) }}</strong><small>{{ $help }}</small></span></label>
          @endforeach
        </div>
      @endif
      <label class="form-label" for="description">Short description (optional)</label>
      <textarea class="form-control mb-3" id="description" name="description" rows="3" maxlength="5000">{{ old('description', $category->description) }}</textarea>
      <label class="form-label" for="photo">Photo (optional, up to 4 MB)</label>
      <div class="d-flex gap-3 align-items-center mb-3"><img class="thumb" id="preview" src="{{ $category->image_url }}" alt=""><input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/gif,image/webp"></div>
      <label class="d-block mb-2"><input class="form-check-input me-2" type="checkbox" name="visible" value="1" @checked(old('settings') ? old('visible') : $category->status === 'ACTIVE')>Show on the website</label>
      @if ($isSub)<label class="d-block mb-2"><input class="form-check-input me-2" type="checkbox" name="top_destination" value="1" @checked(old('settings') ? old('top_destination') : $category->top_destination)>Show under Top Destinations on the home page</label>@endif
      <div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Save</button><a class="btn btn-outline-secondary" href="{{ url('admin/categories') }}">Cancel</a></div>
    </form>
  </div></div>
</div>
@endsection
@push('page-script')
<script>
  document.getElementById('photo').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;
    if (file.size > 4 * 1024 * 1024) { toastr.error('This photo is over 4 MB. Choose a smaller one.'); e.target.value = ''; return; }
    document.getElementById('preview').src = URL.createObjectURL(file);
  });
</script>
@endpush
