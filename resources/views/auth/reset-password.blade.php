@extends('layouts.auth')
@section('content')
<div class="container-xxl"><div class="authentication-wrapper authentication-basic container-p-y"><div class="authentication-inner"><div class="card"><div class="card-body">
  <div class="app-brand justify-content-center"><a class="app-brand-link" href="{{ url('/') }}"><img src="{{ asset('public/assets/img/logo.svg') }}" alt="Thaglobetrotters" height="40"></a></div>
  <h4 class="mb-2">Choose a new password</h4>
  <p class="mb-4">Use at least 8 characters.</p>
  <x-notification />
  <form action="{{ url('reset-password') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control mb-3" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" required>
    <label for="password" class="form-label">New password</label>
    <input type="password" class="form-control mb-3" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required autofocus>
    <label for="password_confirmation" class="form-label">Type it again</label>
    <input type="password" class="form-control mb-3" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
    <button class="btn btn-primary w-100">Save new password</button>
  </form>
  <p class="text-center mt-3 mb-0"><a href="{{ url('forgot') }}">Get a new link</a></p>
  <p class="text-center mt-3 mb-0"><a href="{{ url('login') }}">Back to sign in</a></p>
</div></div></div></div></div>
@endsection
