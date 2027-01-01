{{-- A later page of an article's comments: the article named and linked, then the thread and the form. Page 1 is the article itself. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="answer">
        <header class="band">
            <div class="wrap">
                @include('theme::partials.headline', ['title' => __('Comments on “:title”', ['title' => $page->title]), 'url' => '', 'level' => 1])
                <p class="stand">{{ __('Page :page of :total', ['page' => \Illuminate\Support\Number::format($page->comments->current, locale: app()->getLocale()), 'total' => \Illuminate\Support\Number::format($page->comments->total, locale: app()->getLocale())]) }}</p>
                <p class="way-on"><a class="button" href="{{ $page->url }}">{{ __('Read the article') }}</a></p>
            </div>
        </header>
        <div class="wrap narrow">@include('theme::partials.comments', ['comments' => $page->comments])</div>
    </div>
@endsection
