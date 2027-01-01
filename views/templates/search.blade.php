{{-- The search: the field with the words in it, how many stories match, then each with the words that matched marked. With nothing to show it offers the newest stories, and has no ads. --}}
@extends('theme::layouts.base')

@php
    $search = $page->search;
    $asked = $search !== null && ! $search->empty;
    $found = $asked && $search->results !== [];
    $count = $asked ? \Illuminate\Support\Number::format($search->total, locale: app()->getLocale()) : '';
@endphp
@unless ($found)
    @section('no-ads', 'yes')
@endunless

@section('main')
    <div class="search-page">
        <header class="list-head">
            <div class="wrap">
                <h1>{{ __('Search') }}</h1>
                @include('theme::partials.find', ['id' => 'banner-find-page', 'look' => 'large', 'value' => $search?->query ?? ''])
                @if ($found)
                    <p class="count" role="status">{{ $search->totalCapped ? __('More than :count results for “:query”', ['count' => $count, 'query' => $search->query]) : ($search->total === 1 ? __('1 result for “:query”', ['query' => $search->query]) : __(':count results for “:query”', ['count' => $count, 'query' => $search->query])) }}</p>
                    @include('theme::partials.at', ['pagination' => $page->pagination])
                @elseif ($asked)
                    <p class="count" role="status">{{ __('Nothing matches “:query”', ['query' => $search->query]) }}</p>
                    <p class="intro">{{ __('Check the spelling, or try a shorter or more general word.') }}</p>
                @else
                    <p class="intro">{{ __('Type a word or two to search every article.') }}</p>
                @endif
                @if ($asked && (count($search->sections) > 1 || ($search->section !== null && $search->sections !== [])))
                    <nav class="kinds" aria-label="{{ __('Kinds of result') }}">
                        <a href="{{ $search->allUrl }}"@if ($search->section === null) aria-current="page"@endif>{{ __('All') }}</a>
                        @foreach ($search->sections as $group)
                            <a href="{{ $group->url }}"@if ($group->current) aria-current="page"@endif>{{ $group->label }}</a>
                        @endforeach
                    </nav>
                @endif
            </div>
        </header>
        @if ($found)
            @include('theme::partials.list', ['items' => array_map(fn ($result) => $result->item, $search->results), 'snippets' => array_map(fn ($result): string => $result->snippetHtml, $search->results), 'pagination' => $page->pagination, 'sorts' => $page->sorts])
        @else
            @include('theme::partials.offer')
        @endif
    </div>
@endsection
