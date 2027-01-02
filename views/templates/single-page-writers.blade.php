{{-- The Writers layout, chosen on a page: its title and its own words, then everyone who writes for the site, those with the most articles first. --}}
@extends('theme::layouts.base')

@php($longest = max(4, ...array_map('mb_strlen', preg_split('/[\s-]+/u', $page->title) ?: [''])))

@section('main')
    <div class="writers-page">
        <header class="list-head">
            <div class="wrap">
                @include('theme::partials.trail', ['crumbs' => $page->breadcrumbs ?? []])
                <x-teme::around-title where="before" />
                <div @class(['lh', 'long' => $longest > 12])>
                    <h{{ $isFront ? 2 : 1 }} style="--w:{{ $longest }}">{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
                    <div class="intro">{!! $page->bodyHtml !!}</div>
                </div>
                <x-teme::around-title where="after" />
            </div>
        </header>
        <div class="wrap">
            <x-teme::writers :limit="200" order="published" partial="partials.people" />
            @include('theme::partials.comments', ['comments' => $page->comments])
        </div>
    </div>
@endsection
