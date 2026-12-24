{{--
    The front page: the top story across the page, the next six, the owner's sections with places for ads between them,
    then Latest with its page numbers. The six come off the top of the feed, so nothing is drawn twice and page 2 goes on
    where page 1 stopped. Later pages, and a posts page at an address of its own, have the list alone.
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
            @include('theme::partials.sections', ['region' => 'front-first'])
            @regionHasContent('front-band')
                <div class="front-band"><div class="wrap"><x-teme::region name="front-band" /></div></div>
            @endregionHasContent
            @include('theme::partials.sections', ['region' => 'front-second'])
            @include('theme::partials.ad', ['region' => 'ad-front-middle'])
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
