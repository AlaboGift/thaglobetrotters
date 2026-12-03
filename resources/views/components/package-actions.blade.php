@props(['package'])
<div class="dropdown">
  <button type="button" class="btn p-0" data-bs-toggle="dropdown" aria-label="Actions"><i class="bx bx-dots-vertical-rounded"></i></button>
  <div class="dropdown-menu dropdown-menu-end">
    <a class="dropdown-item" href="{{ url('admin/packages/edit/'.$package->id) }}"><i class="bx bx-edit-alt me-1"></i>Edit</a>
    <a class="dropdown-item" href="{{ url('admin/packages/images', $package->id) }}"><i class="bx bx-image me-1"></i>Images</a>
    <a class="dropdown-item confirm" href="{{ url('admin/packages/publish/'.$package->id) }}"><i class="bx {{ $package->status == 'ACTIVE' ? 'bx-hide' : 'bx-show' }} me-1"></i>{{ $package->status == 'ACTIVE' ? 'Unpublish' : 'Publish' }}</a>
    <a class="dropdown-item confirm text-danger" data-text="This also deletes its images and itinerary." href="{{ url('admin/packages/delete/'.$package->id) }}"><i class="bx bx-trash me-1"></i>Delete</a>
  </div>
</div>
