@extends('layouts.auth')
@section('content')
<div class="container-xxl"><div class="authentication-wrapper authentication-basic container-p-y"><div class="authentication-inner"><div class="card"><div class="card-body">
  <div class="app-brand justify-content-center"><a class="app-brand-link" href="{{ url('/') }}"><img src="{{ asset('public/assets/img/logo.svg') }}" alt="Thaglobetrotters" height="40"></a></div>
  <h4 class="mb-2">Forgot your password?</h4>
  <p class="mb-4">Enter your email and we will send you a link to choose a new one.</p>
  <x-notification />
  <form action="{{ url('forgot') }}" method="POST">
    @csrf
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control mb-3" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
    <button class="btn btn-primary w-100">Send the link</button>
  </form>
  <p class="text-center mt-3 mb-0"><a href="{{ url('login') }}">Back to sign in</a></p>
</div></div></div></div></div>
@endsection
