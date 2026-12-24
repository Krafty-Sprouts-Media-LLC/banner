{{--
    Teme's Featured posts card, given $heading, $items, $images and $region, the place it is in.
    On the front page it is a section, and how many stories it has picks its layout: one is wide, two or three stand in a
    row, four are a wide one over three small ones, five a large one beside four small ones, and rows of three follow.
    On the black band it is a list of titles, and anywhere else a short list for a sidebar.
    Teme doesn't tell the card its category, so its name is a link only when a story is filed under a section of that name.
--}}
@php
    $place = (string) $region;
    $id = 'banner-'.substr(md5($place.$heading.($items[0]->url ?? '')), 0, 8);
    $level = $heading === null ? 2 : 3;
    $home = null;
    foreach ($items as $item) {
        if ($heading !== null && $item->kicker !== null && mb_strtolower($item->kicker->name) === mb_strtolower(trim($heading))) {
            $home = $item->kicker;
        }
    }
    $wide = in_array($place, ['front-first', 'front-second', 'front-last'], true);
    $count = count($items);
    $lead = $count === 1 || $count % 3 === 1 ? 'wide' : ($count % 3 === 2 && $count > 2 ? 'large' : null);
    $first = $lead === null ? [] : array_slice($items, 0, 1);
    $small = $lead === 'large' ? array_slice($items, 1, 4) : [];
    $rows = array_slice($items, count($first) + count($small));
    $across = match (true) {
        $count === 2 => 'two',
        $count === 3 && ($items[0]->image === null || ! $images) && $items[1]->image !== null && $images => 'text-two',
        default => 'three',
    };
    $with = ['level' => $level, 'section' => $home === null, 'pictures' => $images];
@endphp
@if ($items !== [])
    @if ($wide)
        <section class="block"@if ($heading !== null) aria-labelledby="{{ $id }}"@endif>
            @if ($heading !== null)
                <header>
                    <h2 id="{{ $id }}">@if ($home !== null)<a href="{{ $home->url }}">{{ $heading }}</a>@else{{ $heading }}@endif</h2>
                    @if ($home !== null)
                        <p><a href="{{ $home->url }}"><span aria-hidden="true">{{ __('All stories') }}</span><span class="vh">{{ __('All stories in :name', ['name' => $heading]) }}</span></a></p>
                    @endif
                </header>
            @endif
            <div>
                @if ($lead === 'wide')
                    @include('theme::partials.card', ['item' => $first[0], 'kind' => 'wide', 'dek' => true] + $with)
                @elseif ($lead === 'large')
                    <div class="grid lead-list">
                        @include('theme::partials.card', ['item' => $first[0], 'size' => 'cover', 'dek' => true] + $with)
                        <div class="list">
                            @foreach ($small as $item)
                                @include('theme::partials.card', ['item' => $item, 'kind' => 'mini'] + $with)
                            @endforeach
                        </div>
                    </div>
                @endif
                @if ($rows !== [])
                    <div class="grid {{ $across }}">
                        @foreach ($rows as $item)
                            @include('theme::partials.card', ['item' => $item, 'kind' => $count === 4 ? 'mini' : 'top'] + $with)
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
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
                    @include('theme::partials.card', ['item' => $item, 'kind' => 'mini'] + $with)
                @endforeach
            </div>
        </section>
    @endif
@endif
