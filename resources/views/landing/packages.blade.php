@extends('layouts.landing')
@section('content')
<x-page-head :title="$title" :text="$packages->total().' '.Str::plural('trip', $packages->total()).' found'" />
<section class="py-5"><div class="container">
    <form class="filters row g-3 mx-0 mb-4" method="GET" action="{{ url('packages') }}">
        <div class="col-md-6 col-lg-3"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search trips" aria-label="Search trips"></div>
        <div class="col-6 col-md-3 col-lg-2"><select class="form-select" name="type" aria-label="Trip type"><option value="">All types</option>
            @foreach (\App\Enums\CategoryType::getValues() as $type)<option value="{{ strtolower($type) }}" @selected(strtoupper(request('type', '')) === $type)>{{ ucfirst(strtolower($type)) }}</option>@endforeach</select></div>
        <div class="col-6 col-md-3 col-lg-2"><select class="form-select" name="category" aria-label="Destination"><option value="">All places</option>
            @foreach ($destinations as $place)<option value="{{ $place->slug }}" @selected(request('category') === $place->slug)>{{ $place->name }}</option>@endforeach</select></div>
        <div class="col-6 col-md-4 col-lg-2"><input class="form-control" type="number" min="0" name="max_price" value="{{ request('max_price') }}" placeholder="Max price" aria-label="Max price"></div>
        <div class="col-6 col-md-4 col-lg-2"><select class="form-select" name="sort" aria-label="Sort by">
            @foreach (['' => 'Soonest', 'price_low' => 'Lowest price', 'price_high' => 'Highest price'] as $value => $label)<option value="{{ $value }}" @selected(request('sort', '') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-4 col-lg-1"><button class="btn btn-primary text-white w-100 px-2">Go</button></div>
    </form>
    @if ($packages->count())
        <div class="row">@foreach ($packages as $package)<x-package :package="$package" />@endforeach</div>
        {{ $packages->links() }}
    @else
        <div class="text-center py-5"><h3>No trips found</h3><p>Try a different search, or ask us to plan one.</p><a class="btn btn-primary text-white" href="{{ url('package/custom') }}">Plan a custom trip</a></div>
    @endif
</div></section>
@endsection
