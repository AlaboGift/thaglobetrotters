@props(['review', 'showTrip' => false])
<figure {{ $attributes->merge(['class' => 'review-card']) }}>
    <div class="review-head">
        <span class="review-avatar" aria-hidden="true">{{ $review->initials() }}</span>
        <figcaption>
            <strong>{{ $review->name }}</strong>
            <span class="text-muted small d-block">{{ collect([$review->location, $review->created_at?->format('M Y')])->filter()->join(' · ') }}</span>
        </figcaption>
        <x-stars :value="$review->rating" class="ms-auto" />
    </div>
    @if ($review->verified)<span class="review-badge"><i class="bx bxs-badge-check" aria-hidden="true"></i> Travelled with us</span>@endif
    <blockquote class="pre-line mb-0">{{ $review->review }}</blockquote>
    @if ($showTrip && $review->package && $review->package->status === 'ACTIVE')
        <a class="review-trip" href="{{ $review->package->url() }}">{{ $review->package->name }} <i class="bx bx-right-arrow-alt" aria-hidden="true"></i></a>
    @endif
</figure>
