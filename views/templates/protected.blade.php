{{-- An article or a page behind a password: its title, core's line and core's form. No ads. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="answer">
        @include('theme::partials.answer-head', ['title' => $page->title, 'lines' => [e($page->lead())]])
        <div class="wrap narrow"><x-teme::password-form :page="$page" /></div>
    </div>
@endsection
