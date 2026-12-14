@props(['trip'])
<a class="album" href="{{ url('gallery/'.$trip->slug) }}">
  <img src="{{ $trip->coverPhoto()?->thumbUrl() }}" alt="" loading="lazy">
  <span class="album-count"><i class="bx bx-images"></i> {{ $trip->photos_count ?? $trip->photos->count() }}</span>
  <span class="album-text"><strong>{{ $trip->title }}</strong>@if ($trip->place || $trip->trip_date)<small>{{ collect([$trip->place, $trip->dateText()])->filter()->join(' · ') }}</small>@endif</span>
</a>
