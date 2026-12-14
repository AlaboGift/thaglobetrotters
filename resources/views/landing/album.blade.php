@extends('layouts.landing')
@section('content')
<x-page-head :title="$trip->title" :text="collect([$trip->place, $trip->dateText(), $trip->photos->count().' '.Str::plural('photo', $trip->photos->count())])->filter()->join(' · ')" />
<section class="padding-medium"><div class="container">
  <a href="{{ url('gallery') }}" class="d-inline-block mb-4"><i class="bx bx-chevron-left"></i> All past trips</a>
  @if ($trip->description)<p class="lead pre-line mb-4" style="max-width:820px">{{ $trip->description }}</p>@endif
  <div class="shots">
    @foreach ($trip->photos as $i => $photo)
      <a href="{{ $photo->url() }}" data-shot="{{ $i }}"><img src="{{ $photo->thumbUrl() }}" alt="{{ $trip->title }}, photo {{ $i + 1 }}" loading="lazy" @if ($photo->width) width="{{ $photo->width }}" height="{{ $photo->height }}" @endif></a>
    @endforeach
  </div>
  <div class="cta mt-5"><div><h2>Want to be in the next album?</h2><p>See our upcoming trips or plan your own.</p></div><a class="btn btn-lg" href="{{ url('packages') }}">See trips</a></div>
  @if ($others->count())
    <h3 class="mt-5 mb-4">More past trips</h3>
    <div class="row g-4">@foreach ($others as $other)<div class="col-md-4"><x-album-card :trip="$other" /></div>@endforeach</div>
  @endif
</div></section>

<dialog class="viewer" id="viewer" aria-label="Photo viewer">
  <img alt="">
  <p class="viewer-count"></p>
  <button type="button" class="viewer-close" aria-label="Close"><i class="bx bx-x"></i></button>
  <button type="button" class="viewer-prev" aria-label="Previous photo"><i class="bx bx-chevron-left"></i></button>
  <button type="button" class="viewer-next" aria-label="Next photo"><i class="bx bx-chevron-right"></i></button>
</dialog>
<script>
(function () {
  const links = [...document.querySelectorAll('[data-shot]')], box = document.getElementById('viewer'), img = box.querySelector('img');
  let at = 0;
  const show = (i) => { at = (i + links.length) % links.length; img.src = links[at].href; img.alt = links[at].querySelector('img').alt; box.querySelector('.viewer-count').textContent = (at + 1) + ' of ' + links.length; };
  links.forEach((a, i) => a.addEventListener('click', (e) => { e.preventDefault(); show(i); box.showModal(); }));
  box.querySelector('.viewer-prev').onclick = () => show(at - 1);
  box.querySelector('.viewer-next').onclick = () => show(at + 1);
  box.querySelector('.viewer-close').onclick = () => box.close();
  box.addEventListener('click', (e) => { if (e.target === box) box.close(); });
  box.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') show(at - 1); if (e.key === 'ArrowRight') show(at + 1); });
  let x = null;
  box.addEventListener('touchstart', (e) => { x = e.touches[0].clientX; }, { passive: true });
  box.addEventListener('touchend', (e) => { if (x === null) return; const d = e.changedTouches[0].clientX - x; if (Math.abs(d) > 50) show(at + (d < 0 ? 1 : -1)); x = null; });
})();
</script>
@endsection
