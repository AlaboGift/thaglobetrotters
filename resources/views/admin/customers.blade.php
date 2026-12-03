@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><h4 class="mb-0">{{ $title }}</h4>
    <form method="GET"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search name or email" aria-label="Search"></form></div>
  <div class="card">
    @if ($customers->count())
      <div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr></thead><tbody>
        @foreach ($customers as $customer)<tr><td>{{ $customer->name }}</td><td>{{ $customer->email }}</td><td>{{ $customer->phone_number ?: '-' }}</td><td>{{ $customer->created_at?->format('j M Y') }}</td></tr>@endforeach
      </tbody></table></div>
      @if ($customers->hasPages())<div class="p-3">{{ $customers->links() }}</div>@endif
    @else <div class="empty"><i class="bx bx-user"></i>No customers found.</div> @endif
  </div>
</div>
@endsection
