@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><h4 class="mb-0">{{ $title }}</h4>
    <form method="GET"><input type="hidden" name="filter" value="{{ request('filter') }}"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search messages" aria-label="Search"></form></div>
  <div class="tabs">
    <a href="{{ url('admin/messages') }}" class="{{ request('filter') === 'unread' ? '' : 'on' }}">All</a>
    <a href="{{ url('admin/messages?filter=unread') }}" class="{{ request('filter') === 'unread' ? 'on' : '' }}">Unread ({{ $unread }})</a>
  </div>
  <div class="card">
    @if ($messages->count())
      @include('admin.messages._rows')
      @if ($messages->hasPages())<div class="p-3">{{ $messages->links() }}</div>@endif
    @else <div class="empty"><i class="bx bx-message-detail"></i>No messages here yet.</div> @endif
  </div>
</div>
@endsection
