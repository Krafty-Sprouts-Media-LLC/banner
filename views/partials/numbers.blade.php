{{--
    The page numbers Teme works out, as list items, given $pagination. One that phones leave out, so that the rest fit a
    line, is marked far: two pages from this one, with a gap already on its other side.
--}}
@foreach ($pagination->pages() as $at => $link)
    @php
        $links = $pagination->pages();
        $number = $link['number'] === null ? '' : \Illuminate\Support\Number::format($link['number'], locale: app()->getLocale());
        $outer = $links[$link['number'] < $pagination->current ? $at - 1 : $at + 1] ?? null;
        $far = $link['number'] !== null && abs($link['number'] - $pagination->current) === 2 && $outer !== null && $outer['number'] === null;
    @endphp
    <li @class(['far' => $far && count($links) > 7])>@if ($link['number'] === null)<span class="gap" aria-hidden="true">…</span>@elseif ($link['current'])<span aria-current="page"><span class="vh">{{ __('Page :page', ['page' => $number]) }}</span><span aria-hidden="true">{{ $number }}</span></span>@else<a href="{{ $link['url'] }}"><span class="vh">{{ __('Page :page', ['page' => $number]) }}</span><span aria-hidden="true">{{ $number }}</span></a>@endif</li>
@endforeach
