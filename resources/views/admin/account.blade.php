@extends('layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4>{{ $title }}</h4>
  <div class="card" style="max-width:640px"><div class="card-body"><x-notification />
    <form method="POST" action="{{ url('admin/account') }}">@csrf
      <label class="form-label" for="name">Name</label><input class="form-control mb-3" id="name" name="name" value="{{ old('name', $user->name) }}" required>
      <label class="form-label" for="email">Email</label><input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
      <label class="form-label" for="password">New password (leave blank to keep the old one)</label><input class="form-control mb-3" type="password" id="password" name="password" autocomplete="new-password">
      <label class="form-label" for="password_confirmation">Repeat new password</label><input class="form-control mb-3" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
      <label class="form-label" for="current_password">Current password</label><input class="form-control mb-4" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
      <button class="btn btn-primary">Save changes</button>
    </form></div></div>
</div>
@endsection
