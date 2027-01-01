{{--
    A list of stories: a category, a tag, a writer, a date or a type's own page. Its name and what it is about, then on page
    1 the first story on the band, the next three beside its picture as on the front page, and the rest in a list that may
    have a sidebar. A short list keeps its stories together instead. Stories keep the order Teme gives them.
--}}
@extends('theme::layouts.base')

@php
    $subject = $page->subject;
    $items = $page->items;
    $first = $page->pagination->current === 1 ? array_shift($items) : null;
    $next = $first?->image !== null && count($items) >= 6 ? array_splice($items, 0, 3) : [];
    $writer = $subject?->kind === 'author';
    $within = $subject?->kind === 'term' ? $subject->url : null;
@endphp
@if ($page->items === [])
    @section('no-ads', 'yes')
@endif

@section('main')
    <div class="list-page">
        @include('theme::partials.list-head')
        @if ($first !== null)
            @include('theme::partials.cover', ['item' => $first, 'beside' => $next, 'aside' => $next === [], 'signed' => ! $writer, 'within' => $within])
        @endif
        @if ($page->items === [])
            <div class="wrap"><p class="nothing">{{ __('Nothing here yet.') }}</p></div>
            @include('theme::partials.offer')
        @elseif ($items !== [])
            @include('theme::partials.list', ['items' => $items, 'pagination' => $page->pagination, 'sorts' => $page->sorts, 'signed' => ! $writer, 'within' => $within])
        @endif
    </div>
@endsection
