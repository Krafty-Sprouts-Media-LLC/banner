{{--
    A story's title as a heading, given $title, $level and optionally $url and $id. The title's length picks its size: the
    stylesheet reads data-fit and measures the card, so every headline takes about the same room.
--}}
@php
    $length = mb_strlen($title);
    $fit = $length <= 45 ? 's' : ($length <= 80 ? 'm' : ($length <= 108 ? 'l' : 'xl'));
@endphp
<h{{ $level }} class="hed" data-fit="{{ $fit }}"@if (($id ?? null) !== null) id="{{ $id }}" tabindex="-1"@endif>@if (($url ?? '') !== '')<a href="{{ $url }}">{{ $title }}</a>@else{{ $title }}@endif</h{{ $level }}>
