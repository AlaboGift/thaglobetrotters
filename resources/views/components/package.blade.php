@php
    $start = \Carbon\Carbon::parse($package->start_date);
    $days = (int) $start->diffInDays(\Carbon\Carbon::parse($package->end_date)) + 1;
@endphp
<div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
    <a class="trip" href="{{ url('/package/'.$package->slug) }}">
        <div class="trip-photo"><img src="{{ $package->getImageUrl() }}" alt="" loading="lazy"><span class="trip-tag">{{ ucfirst(strtolower($package->category_type)) }}</span></div>
        <div class="trip-body">
            <h3>{{ $package->name }}</h3>
            <p>{{ Str::limit(html_entity_decode(strip_tags($package->description)), 80) }}</p>
            @if ($package->reviews->where('status', 'ACTIVE')->count())<x-package-rating :package="$package" />@endif
            <div class="trip-foot"><span><i class="bx bx-calendar"></i> {{ $package->hasStarted() ? 'Dates passed' : $start->format('j M Y') }}<br>{{ $days }} {{ Str::plural('day', $days) }}</span><strong>{{ money($package->price) }}</strong></div>
        </div>
    </a>
</div>
