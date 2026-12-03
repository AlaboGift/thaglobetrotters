@props(['title', 'text' => null])
<section class="page-head"><div class="container"><h1>{{ $title }}</h1>@if ($text)<p>{{ $text }}</p>@endif</div></section>
