{{--
    The front page: the top story across the page, the next six, then sections, with places for ads between them, and Latest
    with its page numbers. The six come off the top of the feed, so nothing is drawn twice and page 2 goes on where page 1
    stopped. Later pages, and a posts page at an address of its own, have the list alone.
    Banner builds the sections from the categories in the section menu, in its order, or from those the owner chose: two
    before the dark band, one after it, then the rest, the first of those on a tint. Cards the owner adds follow them.
--}}
@extends('theme::layouts.base')

@php
    $subject = $page->feed->subject;
    $home = $subject === null && $page->feed->pagination->current === 1;
    $rest = [...$page->featured, ...$page->feed->items];
    if (! $home && $page->lead !== null) {
        array_unshift($rest, $page->lead);
    }
    $beside = $home && $page->lead !== null && count($rest) >= 4 ? array_splice($rest, 0, 3) : [];
    $row = $home && $beside !== [] && count($rest) >= 6 ? array_splice($rest, 0, 3) : [];

    // The pieces drawn below see these names too, so none is one a piece takes, such as $item, $topic or $section.
    $ownSections = $themeSettings['front_topics'] ?? [];
    foreach ($ownSections === [] ? $navigation['primary'] ?? [] : [] as $place) {
        foreach ($place['url'] === null ? $place['children'] : [$place] as $link) {
            $ownSections[] = $link['term'] ?? null;
        }
    }
    $ownSections = array_slice(array_values(array_filter($ownSections)), 0, (int) ($themeSettings['front_sections'] ?? 6));
    $ownEach = (string) ($themeSettings['front_each'] ?? 'mixed');
    $ownCount = fn (int $at): int => $ownEach === 'mixed' ? [5, 3, 3, 4][$at % 4] : (int) $ownEach;
@endphp

@section('main')
    <div class="latest-page">
        @if ($home)
            @includeWhen($page->lead !== null, 'theme::partials.cover', ['item' => $page->lead, 'beside' => $beside])
            @if ($row !== [])
                <div class="wrap">
                    <div class="grid three first">
                        @foreach ($row as $item)
                            @include('theme::partials.card', ['item' => $item])
                        @endforeach
                    </div>
                </div>
            @endif
            @include('theme::partials.ad', ['region' => 'ad-front'])
            @foreach (array_slice($ownSections, 0, 2, true) as $at => $ownSection)
                <x-teme::items type="post" :term="$ownSection" :limit="$ownCount($at)" :unique="true" partial="partials.own-section" />
            @endforeach
            @include('theme::partials.sections', ['region' => 'front-first'])
            @regionHasContent('front-band')
                <div class="front-band"><div class="wrap"><x-teme::region name="front-band" /></div></div>
            @endregionHasContent
            @foreach (array_slice($ownSections, 2, 1, true) as $at => $ownSection)
                <x-teme::items type="post" :term="$ownSection" :limit="$ownCount($at)" :unique="true" partial="partials.own-section" />
            @endforeach
            @include('theme::partials.sections', ['region' => 'front-second'])
            @include('theme::partials.ad', ['region' => 'ad-front-middle'])
            <div class="own-last">
                @foreach (array_slice($ownSections, 3, null, true) as $at => $ownSection)
                    <x-teme::items type="post" :term="$ownSection" :limit="$ownCount($at)" :unique="true" partial="partials.own-section" />
                @endforeach
            </div>
            @include('theme::partials.sections', ['region' => 'front-last'])
            @include('theme::partials.ad', ['region' => 'ad-front-latest'])
        @endif
        <div class="wrap">
            @if ($rest !== [] || $page->feed->pagination->previous !== null || $page->feed->pagination->next !== null)
                @include('theme::partials.latest', ['items' => $rest, 'pagination' => $page->feed->pagination, 'title' => $subject?->title, 'sorts' => $page->feed->sorts])
            @elseif (! $home || $page->lead === null)
                @if ($subject !== null)
                    <h1 class="page-title">{{ $subject->title }}</h1>
                @endif
                <p class="nothing">{{ __('Nothing published yet.') }}</p>
            @endif
        </div>
    </div>
@endsection
