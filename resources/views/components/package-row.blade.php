@props(['heading', 'packages', 'link', 'shade' => false])
@if ($packages->count())
<section class="padding-medium {{ $shade ? 'bg-primary-subtle' : '' }}"><div class="container">
    <div class="sec-head"><h2>{{ $heading }}</h2><a href="{{ url($link) }}">See all</a></div>
    <div class="row">@foreach ($packages as $package)<x-package :package="$package" />@endforeach</div>
</div></section>
@endif
