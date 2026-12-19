@extends('layouts.landing')
@section('content')
@php
    $photos = $package->images->sortByDesc('id')->sortByDesc('is_default')->values();
    $reviews = $package->approvedReviews;
    $reviewErrors = $errors->getBag('review');
    $start = \Carbon\Carbon::parse($package->start_date);
    $end = \Carbon\Carbon::parse($package->end_date);
@endphp
<style>
    .trip-main{width:100%;height:440px;object-fit:cover;border-radius:16px}
    .trip-thumbs{display:flex;gap:10px;overflow-x:auto;margin-top:10px}
    .trip-thumbs button{border:2px solid transparent;border-radius:12px;padding:0;background:none;flex:none}
    .trip-thumbs button.on{border-color:#EC6C5A}
    .trip-thumbs img{width:110px;height:76px;object-fit:cover;border-radius:10px;display:block}
    .trip-facts{display:flex;flex-wrap:wrap;gap:.5rem 1.5rem;color:#727272}
    .trip-section{border-top:1px solid #eee;padding:1.75rem 0}
    .trip-section h4{margin-bottom:1rem}
    .trip-section :is(ul,ol){padding-left:1.25rem}
    .stops{list-style:none;padding:0!important;margin:0}
    .stops li{position:relative;padding:0 0 1.5rem 3.25rem}
    .stops li:not(:last-child)::before{content:"";position:absolute;left:17px;top:36px;bottom:0;width:2px;background:#eadfe8}
    .stops .dot{position:absolute;left:0;top:0;width:36px;height:36px;border-radius:50%;background:#410D39;color:#fff;display:grid;place-items:center;font-weight:600}
    .book-box{position:sticky;top:24px;border:1px solid #eee;border-radius:16px;padding:1.5rem;background:#fff;box-shadow:0 8px 30px rgba(65,13,57,.08)}
    @media(max-width:767px){.trip-main{height:260px}}
</style>
<section class="py-5"><div class="container">
    <h2 class="fw-bold mb-2">{{ $package->name }}</h2>
    <div class="trip-facts mb-4">
        <span><i class="bx bx-calendar"></i> {{ $start->format('j M Y') }} - {{ $end->format('j M Y') }}</span>
        <span><i class="bx bx-map"></i> {{ $package->start }} to {{ $package->end }}</span>
        @if ($reviews->count())<a href="#reviews" class="text-reset"><x-package-rating :package="$package" /></a>@endif
    </div>
    <div class="row g-5">
        <div class="col-lg-8">
            <img id="tripMain" class="trip-main" src="{{ $package->getImageUrl() }}" alt="{{ $package->name }}">
            @if ($photos->count() > 1)
                <div class="trip-thumbs">
                    @foreach ($photos as $photo)
                        <button type="button" class="{{ $loop->first ? 'on' : '' }}" data-src="{{ $photo->getURL() }}" aria-label="Show photo {{ $loop->iteration }}"><img src="{{ $photo->getURL() }}" alt=""></button>
                    @endforeach
                </div>
            @endif
            <div class="py-4">{!! $package->description !!}</div>
            @foreach (['What is included' => $package->included, 'What is not included' => $package->excluded] as $heading => $html)
                @if (filled(strip_tags($html)))<div class="trip-section"><h4>{{ $heading }}</h4>{!! $html !!}</div>@endif
            @endforeach
            <div class="trip-section"><h4>Itinerary</h4>
                <ol class="stops">
                    <li><span class="dot"><i class="bx bx-map-pin"></i></span><strong>Start: {{ $package->start }}</strong></li>
                    @foreach ($package->itineraries as $item)
                        <li><span class="dot">{{ $loop->iteration }}</span><strong>{{ $item->title }}</strong><div class="text-muted">{{ $item->description }}</div></li>
                    @endforeach
                    <li><span class="dot"><i class="bx bx-flag"></i></span><strong>End: {{ $package->end }}</strong></li>
                </ol>
            </div>
            <div class="trip-section" id="reviews">
                <h4>Reviews</h4>
                @if (session('review_sent'))
                    <div class="alert alert-success" role="status">Thank you for your review! It will show here once we have checked it.</div>
                @endif
                @if ($reviews->count())
                    <div class="review-summary">
                        <div class="text-center"><div class="review-score">{{ number_format($package->ratingAverage(), 1) }}</div><x-stars :value="$package->ratingAverage()" /><div class="text-muted small">{{ $reviews->count() }} {{ Str::plural('review', $reviews->count()) }}</div></div>
                        <div class="review-bars">
                            @for ($star = 5; $star >= 1; $star--)
                                @php $count = $reviews->where('rating', $star)->count(); @endphp
                                <div><span>{{ $star }} <i class="bx bxs-star" aria-hidden="true"></i></span><span class="bar"><span style="width:{{ round($count / $reviews->count() * 100) }}%"></span></span><span class="text-muted">{{ $count }}</span></div>
                            @endfor
                        </div>
                    </div>
                    <div class="review-list">
                        @foreach ($reviews as $review)
                            <x-review-card :review="$review" class="{{ $loop->index >= 4 ? 'd-none extra-review' : '' }}" />
                        @endforeach
                    </div>
                    @if ($reviews->count() > 4)<button type="button" class="btn btn-outline-primary btn-sm mb-3" id="moreReviews">Show all {{ $reviews->count() }} reviews</button>@endif
                @else
                    <p class="text-muted">No reviews yet. Have you been on this trip with us? Be the first to share how it went.</p>
                @endif
                <details class="review-form" @if ($reviewErrors->any() || ! $reviews->count()) open @endif>
                    <summary class="btn btn-primary text-white">Write a review</summary>
                    <form method="POST" action="{{ url('package/'.$package->slug.'/review') }}" class="mt-3" novalidate>
                        @csrf
                        @if ($reviewErrors->any())
                            <div class="alert alert-danger" role="alert"><ul class="mb-0 ps-3">@foreach ($reviewErrors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                        @endif
                        <fieldset class="mb-3">
                            <legend class="form-label fs-6 mb-1">Your rating</legend>
                            <div class="star-input">
                                @for ($star = 5; $star >= 1; $star--)
                                    <input type="radio" name="rating" id="star{{ $star }}" value="{{ $star }}" @checked((int) old('rating') === $star) required>
                                    <label for="star{{ $star }}" title="{{ $star }} {{ Str::plural('star', $star) }}"><i class="bx bxs-star" aria-hidden="true"></i><span class="visually-hidden">{{ $star }} {{ Str::plural('star', $star) }}</span></label>
                                @endfor
                            </div>
                        </fieldset>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="review_name">Your name</label><input class="form-control" id="review_name" name="review_name" value="{{ old('review_name') }}" maxlength="80" autocomplete="name" required></div>
                            <div class="col-md-6"><label class="form-label" for="review_location">City or country <span class="text-muted">(optional)</span></label><input class="form-control" id="review_location" name="review_location" value="{{ old('review_location') }}" maxlength="80" placeholder="e.g. Lagos"></div>
                            <div class="col-12"><label class="form-label" for="review_email">Email</label><input class="form-control" type="email" id="review_email" name="review_email" value="{{ old('review_email') }}" autocomplete="email" required aria-describedby="emailHelp"><small id="emailHelp" class="text-muted">We never show your email. Use the one you booked with so we can mark you as a traveller.</small></div>
                            <div class="col-12"><label class="form-label" for="review_text">Your review</label><textarea class="form-control" id="review_text" name="review" rows="5" minlength="10" maxlength="2000" required placeholder="What did you enjoy? What should other travellers know?">{{ old('review') }}</textarea></div>
                            <div class="hp" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
                        </div>
                        <button class="btn btn-primary text-white mt-3">Send review</button>
                        <small class="text-muted d-block mt-2">We check reviews before they appear.</small>
                    </form>
                </details>
            </div>
        </div>
        <div class="col-lg-4"><div class="book-box" id="book">
            <h3 class="fw-bold mb-0">{{ money($package->price) }}</h3><small class="text-muted">per adult</small>
            @if ($errors->any())
                <div class="alert alert-danger mt-3 mb-0" role="alert"><ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @if ($package->bookable())
                <form method="POST" action="{{ url('package/'.$package->slug.'/book') }}" class="mt-3" id="bookForm">
                    @csrf
                    <label class="form-label" for="name">Full name</label><input class="form-control mb-3" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                    <label class="form-label" for="email">Email</label><input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    <label class="form-label" for="phone">Phone</label><input class="form-control mb-3" type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                    <label class="form-label" for="travelers">Travelers</label>
                    <select class="form-select mb-3" id="travelers" name="travelers" data-price="{{ $package->price }}" data-currency="{{ config('services.paystack.currency') }}">
                        @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}" @selected((int) old('travelers', 1) === $i)>{{ $i }} {{ Str::plural('adult', $i) }}</option>@endfor
                    </select>
                    <div class="d-flex justify-content-between mb-3"><span>Total</span><strong id="total">{{ money($package->price * (int) old('travelers', 1)) }}</strong></div>
                    <button class="btn btn-primary text-white w-100">Pay Now</button>
                    <small class="text-muted d-block text-center mt-2">You will pay safely on Paystack.</small>
                </form>
            @else
                <p class="mt-3">{{ $package->hasStarted() ? 'The dates for this trip have passed.' : 'Online booking is not open for this trip yet.' }}</p>
                <a class="btn btn-primary text-white w-100" href="{{ url('contact') }}">Contact us</a>
            @endif
        </div></div>
    </div>
</div></section>
@if ($packages->count())
    <section class="padding-medium bg-primary-subtle"><div class="container"><h2>You might also like</h2><div class="row mt-xl-3">
        @foreach ($packages as $other)<x-package :package="$other" />@endforeach
    </div></div></section>
@endif
<script>
    document.querySelectorAll('.trip-thumbs button').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('tripMain').src = button.dataset.src;
            document.querySelector('.trip-thumbs .on').classList.remove('on');
            button.classList.add('on');
        });
    });
    const more = document.getElementById('moreReviews');
    if (more) {
        more.addEventListener('click', function () {
            document.querySelectorAll('.extra-review').forEach(function (el) { el.classList.remove('d-none'); });
            more.remove();
        });
    }
    const travelers = document.getElementById('travelers');
    if (travelers) {
        travelers.addEventListener('change', function () {
            const symbols = { USD: '$', NGN: '₦', GHS: 'GH₵', KES: 'KSh', ZAR: 'R' };
            const currency = travelers.dataset.currency;
            const total = travelers.dataset.price * travelers.value;
            document.getElementById('total').textContent = (symbols[currency] || currency + ' ') + total.toLocaleString('en-US', { minimumFractionDigits: total % 1 ? 2 : 0, maximumFractionDigits: 2 });
        });
        document.getElementById('bookForm').addEventListener('submit', function (e) { e.target.querySelector('button').disabled = true; });
        window.addEventListener('pageshow', function () { document.querySelector('#bookForm button').disabled = false; });
    }
</script>
@endsection
