@props(['value' => 0])
@php $value = max(0, min(5, round((float) $value * 2) / 2)); @endphp
<span {{ $attributes->merge(['class' => 'stars']) }} role="img" aria-label="{{ rtrim(rtrim(number_format($value, 1), '0'), '.') }} out of 5 stars">
    @for ($i = 1; $i <= 5; $i++)<i class="bx {{ $value >= $i ? 'bxs-star' : ($value >= $i - .5 ? 'bxs-star-half' : 'bx-star') }}" aria-hidden="true"></i>@endfor
</span>
