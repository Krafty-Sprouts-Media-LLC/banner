{{--
    A section of the front page, given $heading or null, $items, $images, whether their pictures show, and $term, the category
    they are filed under, or null. How many stories it has picks its layout: one is wide, two or three stand in a row, four
    are a wide one over three small ones, five a large one beside four small ones, and rows of three follow.
--}}
@php
    $id = 'banner-'.substr(md5($heading.($items[0]->url ?? '')), 0, 8);
    $level = $heading === null ? 2 : 3;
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
    $with = ['level' => $level, 'section' => $term === null, 'pictures' => $images];
    $total = $term?->count() ?? 0;
    $paths = $term === null ? [] : [$term->url, ...array_map(fn ($above): string => $above->url, array_reverse($term->ancestors()))];
@endphp
<section class="block @if ($term !== null)@include('theme::partials.tone', ['paths' => $paths])@endif"@if ($heading !== null) aria-labelledby="{{ $id }}"@endif>
    @if ($heading !== null)
        <header>
            <h2 id="{{ $id }}">@if ($term !== null)<a href="{{ $term->url }}">{{ $heading }}</a>@else{{ $heading }}@endif</h2>
            @if ($term !== null)
                <p><a href="{{ $term->url }}"><span aria-hidden="true">{{ $total === 1 ? __('1 article') : __('All :count articles', ['count' => \Illuminate\Support\Number::format($total, locale: app()->getLocale())]) }}</span><span class="vh">{{ __('All articles in :name', ['name' => $heading]) }}</span></a></p>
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
