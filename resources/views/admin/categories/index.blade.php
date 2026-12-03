@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div><h4 class="mb-1">{{ $title }}</h4><span class="text-muted">A category is a region, like Africa. A sub-category is a place inside it, like Kenya.</span></div>
    <div class="d-flex gap-2"><input class="form-control" id="find" placeholder="Find a category" aria-label="Find a category"><a class="btn btn-primary text-nowrap" href="{{ url('admin/categories/create') }}"><i class="bx bx-plus me-1"></i>Add category</a></div>
  </div>
  @foreach (\App\Enums\CategoryType::selectables() as $type)
    <h5 class="mt-4 mb-3">{{ ucfirst(strtolower($type)) }} trips</h5>
    <div class="row g-3">
      @forelse ($categories[$type] ?? [] as $category)
        <div class="col-lg-6 cat" data-name="{{ strtolower($category->name.' '.$category->subCategories->pluck('name')->join(' ')) }}"><div class="card h-100"><div class="card-body">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img class="thumb" src="{{ $category->image_url }}" alt="">
            <div class="flex-grow-1"><strong>{{ $category->name }}</strong> @if ($category->status !== 'ACTIVE')<span class="pill">hidden</span>@endif<br><small class="text-muted">{{ $counts[$category->id] ?? 0 }} {{ Str::plural('package', $counts[$category->id] ?? 0) }}</small></div>
            <a class="btn btn-sm btn-outline-primary" href="{{ url('admin/categories/edit/'.$category->id) }}">Edit</a>
            <a class="confirm text-danger" aria-label="Delete {{ $category->name }}" data-text="Delete {{ $category->name }}?" href="{{ url('admin/categories/delete/'.$category->id) }}"><i class="bx bx-trash"></i></a>
          </div>
          @foreach ($category->subCategories as $sub)
            <div class="sub-row"><span class="flex-grow-1">{{ $sub->name }} @if ($sub->top_destination)<span class="pill pill-active">on home page</span>@endif @if ($sub->status !== 'ACTIVE')<span class="pill">hidden</span>@endif</span>
              <small class="text-muted">{{ $subCounts[$sub->id] ?? 0 }} {{ Str::plural('package', $subCounts[$sub->id] ?? 0) }}</small>
              <a href="{{ url('admin/categories/edit/'.$sub->id) }}">Edit</a>
              <a class="confirm text-danger" aria-label="Delete {{ $sub->name }}" data-text="Delete {{ $sub->name }}?" href="{{ url('admin/categories/delete/'.$sub->id) }}"><i class="bx bx-trash"></i></a></div>
          @endforeach
          <a class="d-inline-block mt-3" href="{{ url('admin/categories/create?parent='.$category->id) }}"><i class="bx bx-plus"></i> Add sub-category</a>
        </div></div></div>
      @empty <p class="text-muted">No categories yet.</p> @endforelse
    </div>
  @endforeach
</div>
@endsection
@push('page-script')
<script>
  document.getElementById('find').addEventListener('input', function (e) {
    document.querySelectorAll('.cat').forEach(function (card) { card.hidden = !card.dataset.name.includes(e.target.value.toLowerCase().trim()); });
  });
</script>
@endpush
