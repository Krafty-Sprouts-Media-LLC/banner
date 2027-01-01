{{--
    Teme's Featured posts card, given $heading, $items, $images, $term, the category it lists, or null, and $region, the place
    it is in. On the front page it is a section like those Banner builds, on the dark band a list of titles, and anywhere else
    a short list for a sidebar.
--}}
@php
    $place = (string) $region;
    $term ??= null;
@endphp
@if ($items !== [])
    @if (in_array($place, ['front-first', 'front-second', 'front-last'], true))
        @include('theme::partials.section', ['heading' => $heading, 'items' => $items, 'images' => $images, 'term' => $term])
    @elseif ($place === 'front-band')
        <section>
            @if ($heading !== null)
                <h2>{{ $heading }}</h2>
            @endif
            <ul>
                @foreach ($items as $item)
                    <li>@if ($item->url !== '')<a href="{{ $item->url }}">{{ $item->title }}</a>@else{{ $item->title }}@endif</li>
                @endforeach
            </ul>
        </section>
    @else
        <section class="box picks">
            @if ($heading !== null)
                <h2>{{ $heading }}</h2>
            @endif
            <div class="stack">
                @foreach ($items as $item)
                    @include('theme::partials.card', ['item' => $item, 'kind' => 'mini', 'level' => $heading === null ? 2 : 3, 'section' => $term === null, 'pictures' => $images])
                @endforeach
            </div>
        </section>
    @endif
@endif
