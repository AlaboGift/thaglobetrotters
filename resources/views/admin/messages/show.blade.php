@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <a href="{{ url('admin/messages') }}"><i class="bx bx-chevron-left"></i> All messages</a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-3"><h4 class="mb-0">{{ $item->subject }}</h4>
    <a class="btn btn-primary" href="mailto:{{ $item->email }}"><i class="bx bx-envelope me-1"></i>Reply by email</a></div>
  <div class="card"><div class="card-body">
    <dl class="facts">
      @foreach (['Name' => $item->name, 'Email' => $item->email, 'Phone' => $item->phone ?: '-', 'Received' => $item->created_at->format('j M Y, g:i A')] as $label => $value)
        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
      @endforeach
    </dl>
    <hr class="my-4"><p class="pre">{{ $item->message }}</p>
    <a class="confirm text-danger" data-text="This message will be deleted for good." href="{{ url('admin/messages/delete/'.$item->id) }}">Delete message</a>
  </div></div>
</div>
@endsection
