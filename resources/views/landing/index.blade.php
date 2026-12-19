@extends('layouts.landing')
@section('content')
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 pe-5 mt-5 mt-md-0">
                    <h1 class="text-white">Explore the World with ThaGlobetrotters</h1>
                    <p class="fs-4 my-4 pb-2 sub-header">
                        Unforgettable international and domestic trips designed just for you
                    </p>
                    <div>
                        <x-search-form/>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-package-row heading="Explore the world" :packages="$worldPackages" link="packages?type=international" />
    <x-package-row heading="Explore Nigeria" :packages="$nigerianPackages" link="packages?type=nigerian" shade />

    @if ($topDestinations->count())
    <section class="padding-medium"><div class="container">
        <div class="sec-head"><h2>Top destinations</h2></div>
        <div class="row g-4">
            @foreach ($topDestinations as $top)
                <div class="col-sm-6 col-xl-3"><a class="place" href="{{ url('packages?category='.$top->slug) }}"><img src="{{ $top->cover }}" alt="" loading="lazy"><span>{{ $top->name }}</span></a></div>
            @endforeach
        </div>
    </div></section>
    @endif

    <x-package-row heading="Curated trips" :packages="$curatedPackages" link="packages?type=curated" shade />

    @if ($pastTrips->count())
    <section class="padding-medium"><div class="container">
        <div class="sec-head"><h2>From our past trips</h2><a href="{{ url('gallery') }}">See the gallery</a></div>
        <div class="row g-4">@foreach ($pastTrips as $album)<div class="col-md-4"><x-album-card :trip="$album" /></div>@endforeach</div>
    </div></section>
    @endif

    @if ($reviews->count())
    <section class="padding-medium bg-primary-subtle"><div class="container">
        <div class="sec-head"><h2>What travellers say</h2></div>
        <div class="row g-4">@foreach ($reviews as $review)<div class="col-md-4"><x-review-card :review="$review" show-trip class="h-100 mb-0" /></div>@endforeach</div>
    </div></section>
    @endif

    <section class="padding-medium"><div class="container">
        <div class="sec-head"><h2>How it works</h2></div>
        <div class="row g-4">
            @foreach ([['bx-search', 'Find your trip', 'Search by place, type or price.'], ['bx-credit-card', 'Book online', 'Choose your travelers and pay on Paystack.'], ['bx-map-alt', 'Or plan your own', 'Tell us your idea and we will send you a proposal.']] as [$icon, $heading, $text])
                <div class="col-md-4"><div class="why"><i class="bx {{ $icon }}"></i><h4>{{ $heading }}</h4><p class="text-muted mb-0">{{ $text }}</p></div></div>
            @endforeach
        </div>
        <div class="cta mt-5"><div><h2>Want something different?</h2><p>Tell us where, when and your budget.</p></div><a class="btn btn-lg" href="{{ url('package/custom') }}">Plan a custom trip</a></div>
    </div></section>
@endsection
