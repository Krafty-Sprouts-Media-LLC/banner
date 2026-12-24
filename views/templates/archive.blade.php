{{--
    A list of stories: a category, a tag, a writer, a date or a type's own page. Its name and what it is about, then on page
    1 the first story on the band, and the rest beside a sidebar. Stories keep the order Teme gives them.
--}}
@extends('theme::layouts.base')

@php
    $subject = $page->subject;
    $items = $page->items;
    $first = $page->pagination->current === 1 ? array_shift($items) : null;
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
            @include('theme::partials.cover', ['item' => $first, 'beside' => [], 'aside' => true, 'signed' => ! $writer, 'within' => $within])
        @endif
        @if ($page->items === [])
            <div class="wrap"><p class="nothing">{{ __('Nothing here yet.') }}</p></div>
            @include('theme::partials.offer')
        @elseif ($items !== [])
            @include('theme::partials.list', ['items' => $items, 'pagination' => $page->pagination, 'sorts' => $page->sorts, 'signed' => ! $writer, 'within' => $within])
        @endif
    </div>
@endsection
