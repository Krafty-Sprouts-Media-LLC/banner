{{-- Any error but "page not found". It reads only the error's number, so there is little to fail on. No ads. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@php
    $code = $page->code ?? 500;
@endphp

@section('main')
    <div class="lost">
        <header class="band">
            <div class="wrap">
                @if ($code === 429)
                    <h1>{{ __('Too many requests') }}</h1>
                    <p class="stand">{{ __('Wait a minute, then try again.') }}</p>
                @elseif ($code < 500)
                    <h1>{{ __('This page can’t be opened') }}</h1>
                    <p class="stand">{{ __('Go back and try again, or start from the front page.') }}</p>
                @else
                    <h1>{{ __('This page isn’t working') }}</h1>
                    <p class="stand">{{ __('The problem is on our side. Try again in a few minutes.') }}</p>
                @endif
                <p class="way-on"><a class="button" href="{{ $language->home }}">{{ __('Go to the front page') }}</a></p>
            </div>
        </header>
    </div>
@endsection
