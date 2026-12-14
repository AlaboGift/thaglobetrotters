@extends('layouts.landing')
@section('content')
<x-page-head title="Past trips" text="Photos of our travellers on trips we have run together." />
<section class="padding-medium"><div class="container">
  @if ($trips->count())
    <div class="row g-4">@foreach ($trips as $trip)<div class="col-sm-6 col-lg-4"><x-album-card :trip="$trip" /></div>@endforeach</div>
    <div class="mt-5 d-flex justify-content-center">{{ $trips->links() }}</div>
  @else
    <div class="text-center py-5"><h3>Photos are coming soon</h3><p class="text-muted">Join one of our trips and you could be in the next album.</p><a class="btn btn-primary text-white" href="{{ url('packages') }}">See trips</a></div>
  @endif
</div></section>
@endsection
