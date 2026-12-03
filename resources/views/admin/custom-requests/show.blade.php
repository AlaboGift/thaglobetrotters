@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <a href="{{ url('admin/custom-requests') }}"><i class="bx bx-chevron-left"></i> All requests</a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-3">
    <h4 class="mb-0">{{ $item->name }} <span class="pill pill-{{ strtolower($item->status) }}">{{ strtolower($item->status) }}</span></h4>
    <div class="d-flex gap-2">
      <a class="btn btn-primary" target="_blank" rel="noopener" href="{{ $item->whatsappUrl() }}"><i class="bx bxl-whatsapp me-1"></i>WhatsApp</a>
      <a class="btn btn-outline-primary" href="mailto:{{ $item->email }}"><i class="bx bx-envelope me-1"></i>Email</a>
    </div>
  </div>
  <div class="row g-4">
    <div class="col-lg-8"><div class="card"><div class="card-body">
      <dl class="facts">
        @foreach (['Travel dates' => $item->travel_date, 'Travelers' => $item->travelers, 'Budget' => $item->budget, 'Nationality' => $item->nationality, 'Email' => $item->email, 'WhatsApp' => $item->whatsapp, 'Received' => $item->created_at->format('j M Y, g:i A')] as $label => $value)
          <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
        @endforeach
      </dl>
      <hr class="my-4"><h6>What they want</h6>
      <p class="pre mb-0">{{ $item->comments ?: 'No extra details given.' }}</p>
    </div></div></div>
    <div class="col-lg-4"><div class="card"><div class="card-body">
      <x-notification />
      <form method="POST" action="{{ url('admin/custom-requests/'.$item->id) }}">
        @csrf
        <label class="form-label" for="status">Status</label>
        <select class="form-select mb-3" name="status" id="status">
          @foreach (\App\Enums\CustomRequestStatus::getValues() as $status)<option value="{{ $status }}" @selected(old('status', $item->status) === $status)>{{ ucfirst(strtolower($status)) }}</option>@endforeach
        </select>
        <label class="form-label" for="admin_notes">Private notes</label>
        <textarea class="form-control mb-3" rows="6" name="admin_notes" id="admin_notes">{{ old('admin_notes', $item->admin_notes) }}</textarea>
        <button class="btn btn-primary w-100">Save</button>
      </form>
      <a class="confirm text-danger d-block text-center mt-3" data-text="This request will be deleted for good." href="{{ url('admin/custom-requests/delete/'.$item->id) }}">Delete request</a>
    </div></div></div>
  </div>
</div>
@endsection
